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
        $users = collect([
            ['Demo User', 'demo@example.com'],
            ['Aisha Bello', 'aisha@example.com'],
            ['Tunde Adeyemi', 'tunde@example.com'],
            ['Chioma Okafor', 'chioma@example.com'],
        ])->map(fn ($u) => User::factory()->create(['name' => $u[0], 'email' => $u[1]]));

        $posts = [
            'Technology' => [
                ["Getting started with Laravel", "Laravel gives you routing, a database layer and templates in one place. Start small: make one route, one controller and one view, then add a database table."],
                ["Why every developer should learn Git", "Git keeps a history of your work, so you can go back when something breaks. Commit often and write messages that explain what changed."],
                ["What an API really does", "An API lets one program ask another for data. A mobile app, for example, can request a list of posts and receive them as JSON."],
            ],
            'Campus Life' => [
                ["Making the most of your holiday", "A holiday is a good time to rest and also to learn one new skill. Set a small goal for each day and keep time for family."],
                ["Tips for surviving exam week", "Plan your reading early, sleep well and practise with past questions. Explaining a topic to a friend shows what you still need to revise."],
                ["Working well in group projects", "Agree on who does what from the first day. Share progress often and speak up early when you are stuck."],
            ],
            'Sports' => [
                ["Why campus sports matter", "Sports help students stay fit and meet people outside their department. Even a short game after lectures can clear your head."],
                ["Staying active with a busy timetable", "You do not need a gym to stay active. Walk when you can and stretch between long study sessions."],
                ["What football teaches about teamwork", "A team wins when players trust each other. The same is true of any project with a shared goal."],
            ],
            'Education' => [
                ["How to learn programming faster", "Type the code yourself, run it and read the errors carefully. Small projects teach more than watching videos alone."],
                ["Taking notes you will actually use", "Write ideas in your own words and add one example to each. Review your notes the same week while the lecture is still fresh."],
                ["Preparing for a code defense", "Be ready to explain what each file does and why. Practise by walking through one feature from the route to the database."],
            ],
        ];

        $comments = [
            "This was really helpful, thank you.",
            "I will try this during the holiday.",
            "Good point. I had not thought about it that way.",
            "Can you write more about this topic?",
            "Clear and easy to follow.",
        ];

        $day = 1;

        foreach ($posts as $categoryName => $items) {
            $category = Category::create(['name' => $categoryName, 'slug' => Str::slug($categoryName)]);

            foreach ($items as [$title, $body]) {
                $post = Post::factory()->create([
                    'user_id' => $users->random()->id,
                    'category_id' => $category->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'body' => $body,
                    'published_at' => now()->subDays($day++),
                ]);

                foreach (collect($comments)->random(2) as $text) {
                    Comment::factory()->create([
                        'post_id' => $post->id,
                        'user_id' => $users->random()->id,
                        'body' => $text,
                    ]);
                }
            }
        }
    }
}
