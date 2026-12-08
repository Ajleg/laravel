<?php

namespace Database\Seeders;

use App\Models\Book;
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
        // User::factory(10)->create();
        $user = \App\Models\User::factory(5)->create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password123'),
]);
        $user->books()->create([
            'title' => 'Book 1',
            'author' => 'test author',
            'pages'=> '55',
            'is_finished' => false
        ]);
        $randomUsers = \App\Models\User::factory(5)->create();
        
        $user->books()->create([
            'title' => 'Book 2',
            'author' => 'real author',
            'pages'=> '102',
            'is_finished' => false
        ]);
    }
    
}
