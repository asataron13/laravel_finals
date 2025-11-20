<?php

namespace Database\Factories;

use App\Models\Board;
use Illuminate\Database\Eloquent\Factories\Factory;

class BoardFactory extends Factory
{
    protected $model = Board::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word() . ' Deck',
            'brand' => $this->faker->company(),
            'size' => $this->faker->randomElement(['7.5', '8.0', '8.25', '8.5']),
            'description' => $this->faker->sentence(),
        ];
    }
}
