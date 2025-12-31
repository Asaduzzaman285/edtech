<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CourseUserDashboard extends Model
{
    protected $fillable = [
        'course_id',
        'login_link',
        'username',
        'password'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($courseUserDashboard) {
            $courseUserDashboard->password = Hash::make($courseUserDashboard->password);
        });

        static::updating(function ($courseUserDashboard) {
            if ($courseUserDashboard->isDirty('password')) {
                $courseUserDashboard->password = Hash::make($courseUserDashboard->password);
            }
        });
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(DashboardLogin::class);
    }
}
