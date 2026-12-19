<?php

namespace Database\Factories;

use App\Enums\Mood;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quote>
 */
class QuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'content' => fake()->sentence(8),
            'mood' => fake()->randomElement(Mood::cases()),
        ];
    }

    /**
     * Place the quote in the given chapter.
     */
    public function inMood(Mood $mood): static
    {
        return $this->state(fn (array $attributes) => [
            'mood' => $mood,
        ]);
    }
}
