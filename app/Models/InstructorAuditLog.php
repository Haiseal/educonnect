<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class InstructorAuditLog extends Model
{
    protected $fillable = [
        'instructor_id',
        'action',
        'course_id',
        'ip_address',
        'user_agent',
        'request_data',
        'status_code',
    ];

    protected $casts = [
        'request_data' => 'array',
        'created_at' => 'datetime',
    ];

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function scopeInstructor(Builder $query, $instructorId)
    {
        return $query->where('instructor_id', $instructorId);
    }

    public function scopeDateRange(Builder $query, $from = null, $to = null)
    {
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query;
    }
}