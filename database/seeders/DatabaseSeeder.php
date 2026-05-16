<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()
        ->count(100)
        ->has(Post::factory()->count(5)->has(
                Comment::factory()->count(1) // 3 comments per post
            ))
        ->create();
    }
}
