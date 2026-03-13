<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Part5CrudDemoController extends Controller
{
    // 1) CREATE: demo create() + new/save()
    public function createDemo()
    {
        // Method 1: create() - mass assignment
        $c1 = Course::create([
            'category_id' => 1,
            'title' => 'Part5 Course Create() ' . now()->format('His'),
            'slug' => 'part5-create-' . Str::random(6),
            'description' => 'Created by Course::create()',
            'price' => 1000000,
            'level' => 'beginner',
            'published' => true,
            'students_count' => 0,
        ]);

        // // Method 2: new + save()
        $c2 = new Course();
        $c2->category_id = 1;
        $c2->title = 'Part5 Course new/save ' . now()->format('His');
        $c2->slug = 'part5-newsave-' . Str::random(6);
        $c2->description = 'Created by new Course() + save()';
        $c2->price = 1200000;
        $c2->level = 'intermediate';
        $c2->published = false;
        $c2->students_count = 0;
        $c2->save();

        return response()->json([
            'method_create' => ['id' => $c1->id, 'slug' => $c1->slug, 'title' => $c1->title],
            'method_new_save' => ['id' => $c2->id, 'slug' => $c2->slug, 'title' => $c2->title],
        ]);
    }

    // 2) READ: demo where/orderBy/count/exists/select
    public function readDemo()
    {
        $total = Course::count();
        $publishedCount = Course::where('published', true)->count();
        $exists = Course::where('level', 'beginner')->exists();

        $latest5 = Course::select('id', 'title', 'slug', 'price', 'published')
            ->latest()
            ->take(5)
            ->get();

        $priceRange = Course::whereBetween('price', [500000, 1500000])->count();

        return response()->json([
            'total_courses' => $total,
            'published_courses' => $publishedCount,
            'any_beginner_exists' => $exists,
            'count_price_500k_1500k' => $priceRange,
            'latest_5' => $latest5,
        ]);
    }

    // 3) UPDATE: demo update() + mass update + increment
    public function updateDemo()
    {
        $course = Course::latest()->first();
        if (!$course) {
            return response()->json(['error' => 'No course found. Run /part5/create first.'], 400);
        }

        // Method 1: update 1 record
        $course->update([
            'price' => $course->price + 100000,
            'published' => true,
        ]);

        // increment students_count
        $course->increment('students_count', 1);

        // Method 2: mass update
        $massUpdated = Course::where('level', 'beginner')->update(['price' => 990000]);

        return response()->json([
            'updated_course' => $course->only(['id', 'title', 'price', 'published', 'students_count']),
            'mass_updated_beginner_rows' => $massUpdated,
        ]);
    }

    // 4) DELETE: demo delete() + destroy() + where()->delete()
    public function deleteDemo()
    {
        $latest = Course::latest()->first();
        if (!$latest) {
            return response()->json(['error' => 'No course found. Run /part5/create first.'], 400);
        }

        // Method 1: delete() 1 record
        $deletedId = $latest->id;
        $latest->delete();

        // Method 2: destroy() (xóa theo id) - xóa 1 record bất kỳ còn lại
        $any = Course::first();
        $destroyed = $any ? Course::destroy($any->id) : 0;

        // Method 3: mass delete (ví dụ xóa unpublished)
        $massDeleted = Course::where('published', false)->delete();

        return response()->json([
            'deleted_by_delete()' => $deletedId,
            'destroy_result' => $destroyed,
            'mass_deleted_unpublished' => $massDeleted,
        ]);
    }

    // Pagination demo (không làm tốt trong tinker)
    public function paginateDemo()
    {
        $courses = Course::latest()->paginate(5);
        return response()->json($courses);
    }
}
