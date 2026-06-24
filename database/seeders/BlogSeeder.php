<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
	public function run(): void
	{
		Blog::create([
			'title' => 'Welcome to CaptainMount Blog',
			'slug' => 'welcome-to-captainmount-blog',
			'excerpt' => 'This is the first blog post on CaptainMount.',
			'content' => 'We are excited to launch our new trekking blog! Stay tuned for updates, stories, and tips.',
			'featured_image' => null,
			'status' => 'published',
		]);
	}
}
