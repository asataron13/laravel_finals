<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\User;
use App\Models\Board;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    protected $model = Listing::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'condition' => $this->faker->randomElement(['new','used','like new']),
            'user_id' => User::factory(),
            'board_id' => Board::factory(),
        ];
    }
}
