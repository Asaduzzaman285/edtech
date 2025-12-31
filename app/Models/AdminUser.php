<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class AdminUser extends Model
{
    protected $fillable = [
        'username',
        'password',
        'name'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($adminUser) {
            $adminUser->password = Hash::make($adminUser->password);
        });

        static::updating(function ($adminUser) {
            if ($adminUser->isDirty('password')) {
                $adminUser->password = Hash::make($adminUser->password);
            }
        });
    }
}
