<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class DashboardLogin extends Model
{
    protected $fillable = [
        'course_user_dashboard_id',
        'login_time',
        'ip_address',
        'device_info'
    ];

    protected $casts = [
        'login_time' => 'datetime',
    ];

    public function courseUserDashboard()
    {
        return $this->belongsTo(CourseUserDashboard::class);
    }
}
