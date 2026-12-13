<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء يوزر أساسي لو مش موجود
        $user = User::first() ?? User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            ]);
            
            // إنشاء 5 أقسام
            $categories = Category::factory(5)->create();

        // إنشاء 15 مقال وتوزيعهم على الأقسام واليوزر
        Post::factory(15)->create([
            'category_id' => fn () => $categories->random()->id,
            'user_id' => $user->id,
        ]);
    }
}