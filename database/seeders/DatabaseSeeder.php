<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Board;
use App\Models\Listing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // create or update a test user to avoid duplicate unique constraint errors
        $user = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
            ]
        );

        // create some boards
        $boards = Board::factory()->count(10)->create();

        // create listings attached to existing user and boards
        Listing::factory()->count(20)->create([
            'user_id' => $user->id,
        ]);
    }
}
