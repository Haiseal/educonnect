<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'level',
        'duration',
        'thumbnail',
        'published',
        'students_count'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'price' => 'decimal:2',
        'published' => 'boolean'
    ];

    /**
     * Get the category that owns the course
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all lessons for this course
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * Scope a query to only include published courses
     */
    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    /**
     * Scope a query to filter by level
     */
    public function scopeLevel($query, $level)
    {
        return $query->where('level', $level);
    }
}
