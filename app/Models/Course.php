<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'is_active'
    ];

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function userDashboards()
    {
        return $this->hasMany(CourseUserDashboard::class);
    }
    
    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}
