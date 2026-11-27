<?php

namespace Database\Factories;

use App\Models\Competition;
use App\Models\Result;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Result>
 */
class ResultFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     * #[Fillable(['point', 'competition_id', 'user_id'])]
     */
    public function definition(): array
    {
        return [
            'point' => fake()->numberBetween(1, 10),
            'competition_id' => Competition::all()->random()->id,
            'user_id' => User::all()->random()->id
        ];
    }
}
