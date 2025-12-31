<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseEnrollment extends Model
{
    protected $fillable = [
        'course_id',
        'father_name',
        'mother_name',
        'parent_phone',
        'personal_phone',
        'school_name',
        'roll_number',
        'payment_method',
        'payment_number',
        'transaction_id',
        'enrollment_id',
        'is_active'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($enrollment) {
            // Generate unique enrollment ID
            $enrollment->enrollment_id = 'ENR-' . date('Y') . '-' . strtoupper(Str::random(6));
        });
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function dashboard()
    {
        return $this->hasOne(EnrollmentDashboard::class);
    }
}
