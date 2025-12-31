<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSession extends Model
{
    protected $fillable = [
        'class_id',
        'admin_id',
        'session_id',
        'start_time',
        'end_time',
        'status'
    ];
    
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime'
    ];
    
    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }
}