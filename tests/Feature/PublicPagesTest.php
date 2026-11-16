<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Публічні сторінки: головна, каталог, пошук, фільтрація, пагінація, 404.
 */
class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_upcoming_published_items(): void
    {
        $upcoming = Item::factory()->create(['title' => 'Майбутній курс зв\'язку']);
        $draft = Item::factory()->draft()->create(['title' => 'Прихована чернетка']);
        $past = Item::factory()->started()->create(['title' => 'Курс, що вже триває']);

        $this->get('/')
            ->assertOk()
            ->assertSee($upcoming->title)
            ->assertDontSee($draft->title)
            ->assertDontSee($past->title)
            ->assertSee('Перейти до каталогу');
    }

    public function test_catalog_shows_only_published_items(): void
    {
        Item::factory()->create(['title' => 'Опублікований курс']);
        Item::factory()->draft()->create(['title' => 'Курс-чернетка']);
        Item::factory()->archived()->create(['title' => 'Архівний курс']);

        $this->get('/items')
            ->assertOk()
            ->assertSee('Опублікований курс')
            ->assertDontSee('Курс-чернетка')
            ->assertDontSee('Архівний курс');
    }

    public function test_catalog_search_by_title(): void
    {
        Item::factory()->create(['title' => 'Основи кіберзахисту']);
        Item::factory()->create(['title' => 'Радіозв\'язок тактичної ланки']);

        $this->get('/items?q=кібер')
            ->assertOk()
            ->assertSee('Основи кіберзахисту')
            ->assertDontSee('Радіозв&#039;язок тактичної ланки', false);
    }

    public function test_catalog_filter_by_category_and_date(): void
    {
        $cyber = Category::factory()->create(['slug' => 'cyber']);
        $comms = Category::factory()->create(['slug' => 'comms']);
        Item::factory()->for($cyber)->create(['title' => 'Курс кібер ранній', 'starts_at' => now()->addDays(3)]);
        Item::factory()->for($cyber)->create(['title' => 'Курс кібер пізній', 'starts_at' => now()->addDays(40)]);
        Item::factory()->for($comms)->create(['title' => 'Курс звязку']);

        $this->get('/items?category=cyber')
            ->assertSee('Курс кібер ранній')->assertSee('Курс кібер пізній')->assertDontSee('Курс звязку');

        $to = now()->addDays(10)->toDateString();
        $this->get("/items?category=cyber&date_to={$to}")
            ->assertSee('Курс кібер ранній')->assertDontSee('Курс кібер пізній');
    }

    public function test_catalog_paginates_by_nine_and_keeps_query(): void
    {
        Item::factory()->count(12)->create();

        $response = $this->get('/items?q=Курс');
        $response->assertOk();
        $this->assertCount(9, $response->viewData('items'));
        $response->assertSee('q=%D0%9A%D1%83%D1%80%D1%81&amp;page=2', false);
    }

    public function test_catalog_shows_message_when_nothing_found(): void
    {
        $this->get('/items?q=неіснуючий')->assertSee('За вашим запитом нічого не знайдено');
    }

    public function test_item_page_shows_seat_counters(): void
    {
        $item = Item::factory()->create(['capacity' => 20]);
        \App\Models\Application::factory()->count(15)->for($item)->create();

        $response = $this->get("/items/{$item->id}")->assertOk();
        $this->assertSame(5, $response->viewData('item')->availableSeats());
        $response->assertSee('data-testid="free-seats">5<', false);
    }

    public function test_missing_item_returns_404(): void
    {
        $this->get('/items/999999')->assertNotFound();
    }

    public function test_draft_item_is_hidden_from_public(): void
    {
        $item = Item::factory()->draft()->create();
        $this->get("/items/{$item->id}")->assertNotFound();
    }
}
