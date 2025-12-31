<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EnrollmentDashboard extends Model
{
    protected $fillable = [
        'course_enrollment_id',
        'login_link',
        'username',
        'password'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($dashboard) {
            // Hash the password
            $dashboard->password = Hash::make($dashboard->password);
            
            // Generate unique login link
            $dashboard->login_link = Str::random(32);
            
            // Generate username if not provided
            if (empty($dashboard->username)) {
                $dashboard->username = 'user_' . strtolower(Str::random(8));
            }
        });

        static::updating(function ($dashboard) {
            // Hash password if it's being updated
            if ($dashboard->isDirty('password')) {
                $dashboard->password = Hash::make($dashboard->password);
            }
        });
    }

    public function courseEnrollment()
    {
        return $this->belongsTo(CourseEnrollment::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(EnrollmentLoginLog::class);
    }
}
