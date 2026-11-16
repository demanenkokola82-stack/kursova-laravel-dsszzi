<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * CRUD-операції адміністратора, валідація та завантаження зображень.
 */
class AdminItemCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        Storage::fake('public');
    }

    private function validData(array $override = []): array
    {
        return array_merge([
            'title' => 'Захист інформації в ІКС',
            'description' => 'Детальний опис курсу для військовослужбовців підрозділів зв\'язку.',
            'category_id' => Category::factory()->create()->id,
            'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(20)->format('Y-m-d\TH:i'),
            'capacity' => 25,
            'status' => 'draft',
        ], $override);
    }

    public function test_admin_pages_render(): void
    {
        $item = Item::factory()->create();

        $this->actingAs($this->admin)->get('/admin/items')->assertOk()->assertSee($item->title);
        $this->get('/admin/items/create')->assertOk()->assertSee('Створення курсу');
        $this->get("/admin/items/{$item->id}")->assertOk()->assertSee($item->title);
        $this->get("/admin/items/{$item->id}/edit")->assertOk()->assertSee('value="'.e($item->title).'"', false);
        $this->get('/admin/items/999999/edit')->assertNotFound();
    }

    public function test_admin_creates_item_with_image(): void
    {
        $data = $this->validData(['image' => UploadedFile::fake()->image('cover.png', 800, 450)->size(300)]);

        $response = $this->actingAs($this->admin)->post('/admin/items', $data);

        $item = Item::firstOrFail();
        $response->assertRedirect(route('admin.items.show', $item));
        $this->assertSame($this->admin->id, $item->created_by);
        $this->assertNotNull($item->image_path);
        Storage::disk('public')->assertExists($item->image_path);

        $this->get('/admin/items')->assertSee('Захист інформації в ІКС');
    }

    public function test_validation_rejects_invalid_data(): void
    {
        $this->actingAs($this->admin)->post('/admin/items', [
            'title' => 'Abc',
            'description' => 'Короткий',
            'category_id' => 9999,
            'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
            'ends_at' => now()->subDays(2)->format('Y-m-d\TH:i'),
            'capacity' => 0,
            'status' => 'draft',
            'image' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['title', 'description', 'category_id', 'starts_at', 'ends_at', 'capacity', 'image']);

        $this->assertDatabaseCount('items', 0);
    }

    public function test_image_larger_than_2mb_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/items', $this->validData(['image' => UploadedFile::fake()->image('big.jpg')->size(2500)]))
            ->assertSessionHasErrors('image');
    }

    public function test_admin_updates_item_and_replaces_image(): void
    {
        Storage::disk('public')->put('items/old.png', 'x');
        $item = Item::factory()->create(['image_path' => 'items/old.png']);

        $this->actingAs($this->admin)->put("/admin/items/{$item->id}", $this->validData([
            'title' => 'Оновлена назва курсу',
            'category_id' => $item->category_id,
            'status' => 'published',
            'image' => UploadedFile::fake()->image('new.webp'),
        ]))->assertRedirect(route('admin.items.show', $item));

        $item->refresh();
        $this->assertSame('Оновлена назва курсу', $item->title);
        Storage::disk('public')->assertMissing('items/old.png');
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_update_allows_unchanged_past_start_date(): void
    {
        $item = Item::factory()->started()->create();

        $this->actingAs($this->admin)->put("/admin/items/{$item->id}", $this->validData([
            'category_id' => $item->category_id,
            'starts_at' => $item->starts_at->format('Y-m-d\TH:i'),
            'ends_at' => $item->ends_at->format('Y-m-d\TH:i'),
        ]))->assertSessionHasNoErrors();
    }

    public function test_capacity_cannot_be_less_than_active_applications(): void
    {
        $item = Item::factory()->create(['capacity' => 10]);
        Application::factory()->count(4)->for($item)->create();

        $this->actingAs($this->admin)->put("/admin/items/{$item->id}", $this->validData([
            'category_id' => $item->category_id,
            'capacity' => 3,
        ]))->assertSessionHasErrors('capacity');

        $this->assertSame(10, $item->fresh()->capacity);
    }

    public function test_item_without_applications_is_deleted(): void
    {
        $item = Item::factory()->create();

        $this->actingAs($this->admin)->delete("/admin/items/{$item->id}")
            ->assertRedirect(route('admin.items.index'));

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_item_with_applications_is_archived_instead_of_deleted(): void
    {
        $item = Item::factory()->create();
        Application::factory()->for($item)->cancelled()->create();

        $this->actingAs($this->admin)->delete("/admin/items/{$item->id}")
            ->assertSessionHas('warning');

        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'archived']);
    }

    public function test_publishing_makes_item_visible_in_catalog(): void
    {
        $item = Item::factory()->draft()->create(['title' => 'Новий потік радіозв\'язку']);
        $this->get('/items')->assertDontSee('Новий потік радіозв&#039;язку', false);

        $this->actingAs($this->admin)->patch("/admin/items/{$item->id}/status", ['status' => 'published']);

        $this->get('/items')->assertSee('Новий потік радіозв&#039;язку', false);
    }

    public function test_admin_sees_item_applications_and_statistics(): void
    {
        $user = User::factory()->create(['name' => 'Сидоренко Олег']);
        $item = Item::factory()->create(['capacity' => 5]);
        Application::factory()->for($item)->for($user)->create();
        Application::factory()->for($item)->cancelled()->create();

        $this->actingAs($this->admin)->get("/admin/items/{$item->id}/applications")
            ->assertOk()->assertSee('Сидоренко Олег')->assertSee('Скасована');

        $response = $this->actingAs($this->admin)->get('/admin/statistics')->assertOk();
        $stats = $response->viewData('stats');
        $this->assertSame(1, $stats['items_total']);
        $this->assertSame(1, $stats['items_published']);
        $this->assertSame(1, $stats['applications_active']);
        $this->assertSame(1, $stats['applications_cancelled']);
        $this->assertSame(User::where('role', 'user')->count(), $stats['users_total']);
        $this->assertSame($item->id, $response->viewData('topItems')->first()->id);
    }
}
