<?php

namespace Database\Factories;

use App\Models\Competition;
use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Competition>
 */
class CompetitionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     * #[Fillable(['description', 'place_id', 'time'])]
     */
    public function definition(): array
    {
        return [
            'description' => fake()->words(5, true),
            'place_id' => Place::all()->random()->id,
            'time' => fake()->dateTime()
        ];
    }
}
