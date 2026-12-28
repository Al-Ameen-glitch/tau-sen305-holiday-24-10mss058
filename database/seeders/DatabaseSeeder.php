<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
        ]);

        $users = User::factory(4)->create()->push($demo);

        $categories = collect(['Technology', 'Campus Life', 'Sports', 'Education'])
            ->map(fn ($name) => Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]));

        for ($i = 0; $i < 20; $i++) {
            $post = Post::factory()->create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

            Comment::factory(2)->create([
                'post_id' => $post->id,
                'user_id' => $users->random()->id,
            ]);
        }
    }
}
