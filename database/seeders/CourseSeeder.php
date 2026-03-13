<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->error('No categories found! Run CategorySeeder first.');
            return;
        }

        $levels = ['beginner', 'intermediate', 'advanced'];

        foreach (range(1, 50) as $i) {
            $category = $categories->random();

            Course::create([
                'category_id' => $category->id,
                'title' => "Course {$i}: " . fake()->sentence(3),
                'slug' => "course-{$i}-" . fake()->slug(2),
                'description' => fake()->paragraph(3),
                'price' => fake()->numberBetween(500000, 2000000),
                'level' => $levels[array_rand($levels)],
                'duration' => fake()->numberBetween(4, 20) . ' weeks',
                'thumbnail' => "course-{$i}.jpg",
                'published' => fake()->boolean(80),
                'students_count' => fake()->numberBetween(10, 5000),
            ]);
        }

        $this->command->info('Created 50 courses');
    }
}