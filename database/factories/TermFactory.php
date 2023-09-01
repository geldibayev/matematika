<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Term>
 */
class TermFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'term_qq' => fake()->unique()->firstName(),
            'term_ru' => fake()->unique()->firstName(),
            'term_en' => fake()->unique()->firstName(),
            'katex' => fake()->text(),
            'views' => fake()->numberBetween(2, 100),
            'category_id' => fake()->numberBetween(1, 34),
            'user_id' => fake()->numberBetween(1, 4),
        ];
    }
}
