<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Механізм подання та скасування заявок, особистий кабінет.
 */
class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_submits_application(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        $this->actingAs($user)->post("/items/{$item->id}/applications")->assertSessionHas('success');

        $this->assertDatabaseHas('applications', ['user_id' => $user->id, 'item_id' => $item->id, 'status' => 'active']);
    }

    public function test_duplicate_application_is_not_created(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        $this->actingAs($user)->post("/items/{$item->id}/applications");
        $this->actingAs($user)->post("/items/{$item->id}/applications")->assertSessionHas('error');

        $this->assertSame(1, Application::count());
    }

    public function test_control_example_20_seats_15_active(): void
    {
        $item = Item::factory()->create(['capacity' => 20]);
        Application::factory()->count(15)->for($item)->create();
        $this->assertSame(5, $item->availableSeats());

        $this->actingAs(User::factory()->create())->post("/items/{$item->id}/applications");

        $this->assertSame(4, $item->fresh()->availableSeats());
    }

    public function test_full_item_blocks_new_applications(): void
    {
        $item = Item::factory()->create(['capacity' => 2]);
        Application::factory()->count(2)->for($item)->create();

        $this->actingAs(User::factory()->create())->post("/items/{$item->id}/applications")
            ->assertSessionHas('error', 'На жаль, вільних місць на курсі немає.');

        $this->assertSame(2, $item->activeApplications()->count());
    }

    public function test_cannot_apply_to_archived_draft_or_started_items(): void
    {
        $user = User::factory()->create();
        foreach ([Item::factory()->archived()->create(), Item::factory()->draft()->create(), Item::factory()->started()->create()] as $item) {
            $this->actingAs($user)->post("/items/{$item->id}/applications")->assertSessionHas('error');
        }
        $this->assertDatabaseCount('applications', 0);
    }

    public function test_cancel_frees_seat_and_reapply_reactivates_same_record(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['capacity' => 1]);

        $this->actingAs($user)->post("/items/{$item->id}/applications");
        $application = Application::firstOrFail();
        $this->assertSame(0, $item->fresh()->availableSeats());

        $this->actingAs($user)->delete("/applications/{$application->id}")->assertSessionHas('success');
        $this->assertSame('cancelled', $application->fresh()->status);
        $this->assertSame(1, $item->fresh()->availableSeats());

        $this->actingAs($user)->post("/items/{$item->id}/applications");
        $this->assertSame(1, Application::count());
        $this->assertSame('active', $application->fresh()->status);
    }

    public function test_user_cannot_cancel_foreign_application(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $application = Application::factory()->for($owner)->create();

        $this->actingAs($other)->delete("/applications/{$application->id}")->assertForbidden();
        $this->assertSame('active', $application->fresh()->status);
    }

    public function test_cabinet_shows_only_own_applications(): void
    {
        $user = User::factory()->create(['name' => 'Ковальчук Іван']);
        $mine = Application::factory()->for($user)->create();
        $foreign = Application::factory()->create();

        $this->actingAs($user)->get('/cabinet')
            ->assertOk()
            ->assertSee('Ковальчук Іван')
            ->assertSee($user->email)
            ->assertSee($mine->item->title)
            ->assertDontSee($foreign->item->title)
            ->assertSee('Скасувати');
    }

    public function test_cabinet_shows_empty_message(): void
    {
        $this->actingAs(User::factory()->create())->get('/cabinet')->assertSee('Ви ще не подали жодної заявки');
    }

    public function test_detail_page_shows_cancel_button_for_active_application(): void
    {
        $user = User::factory()->create();
        $application = Application::factory()->for($user)->create();

        $this->actingAs($user)->get("/items/{$application->item_id}")
            ->assertSee('Скасувати заявку')
            ->assertDontSee('Подати заявку</button>', false);
    }
}
