<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::all();

        if ($courses->isEmpty()) {
            $this->command->error('No courses found! Run CourseSeeder first.');
            return;
        }

        foreach ($courses as $course) {
            $lessonCount = rand(10, 15);

            foreach (range(1, $lessonCount) as $order) {
                Lesson::create([
                    'course_id' => $course->id,
                    'title' => "Lesson {$order}: " . fake()->sentence(4),
                    'content' => fake()->paragraphs(3, true),
                    'order' => $order,
                    'duration' => fake()->numberBetween(15, 90),
                ]);
            }
        }

        $this->command->info('Created lessons for all courses');
    }
}