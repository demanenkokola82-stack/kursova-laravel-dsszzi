<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDays(fake()->numberBetween(5, 60))->setTime(9, 0);

        return [
            'category_id' => Category::factory(),
            'created_by' => User::factory()->admin(),
            'title' => 'Курс '.fake()->unique()->words(3, true),
            'description' => fake()->paragraphs(2, true),
            'starts_at' => $start,
            'ends_at' => (clone $start)->addDays(10)->setTime(17, 0),
            'capacity' => 20,
            'image_path' => null,
            'status' => Item::STATUS_PUBLISHED,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => Item::STATUS_DRAFT]);
    }

    public function archived(): static
    {
        return $this->state(['status' => Item::STATUS_ARCHIVED]);
    }

    public function started(): static
    {
        return $this->state([
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(5),
        ]);
    }
}
