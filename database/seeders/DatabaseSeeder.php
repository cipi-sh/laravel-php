<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public const DEMO_EMAIL = 'demo@cipi.sh';

    public const DEMO_PASSWORD = 'Demo[123]@_CiPi!!!';

    /**
     * Seed the demo account and the demo posts every edition of the blog shares.
     * Running it again restores the demo posts and keeps the account's password.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => self::DEMO_EMAIL],
            ['name' => 'Cipi Demo', 'password' => self::DEMO_PASSWORD],
        );

        $posts = json_decode(file_get_contents(database_path('data/posts.json')), true, flags: JSON_THROW_ON_ERROR);

        foreach ($posts as $post) {
            $user->posts()->updateOrCreate(['slug' => $post['slug']], [
                'title' => $post['title'],
                'excerpt' => $post['excerpt'],
                'body' => $post['body'],
                'published_at' => $post['published'] ? now()->subDays($post['days_ago']) : null,
            ]);
        }
    }
}
