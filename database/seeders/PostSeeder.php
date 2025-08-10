<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        if ($users->count() > 0) {
            // Create sample posts
            Post::create([
                'title' => 'Sample Post 1',
                'description' => 'This is a sample post description. It contains some text to demonstrate the functionality of the posts system. Users can create posts with titles, descriptions, and contact information.',
                'contact_phone' => '1234567890',
                'user_id' => $users->first()->id,
            ]);

            Post::create([
                'title' => 'Another Sample Post',
                'description' => 'This is another sample post to show how multiple posts work in the system. Each post has a unique title and description, and is associated with a specific user.',
                'contact_phone' => '9876543210',
                'user_id' => $users->first()->id,
            ]);

            if ($users->count() > 1) {
                Post::create([
                    'title' => 'User Post Example',
                    'description' => 'This post was created by a different user to demonstrate the multi-user functionality of the system. Each user can manage their own posts.',
                    'contact_phone' => '5555555555',
                    'user_id' => $users->get(1)->id,
                ]);
            }
        }
    }
}
