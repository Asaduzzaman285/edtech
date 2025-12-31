<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentLoginLog extends Model
{
    protected $fillable = [
        'enrollment_dashboard_id',
        'login_time',
        'ip_address',
        'device_info'
    ];

    protected $casts = [
        'login_time' => 'datetime',
    ];

    public function enrollmentDashboard()
    {
        return $this->belongsTo(EnrollmentDashboard::class);
    }
}
