<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'date_time',
        'joining_link',
        'recorded_link'
    ];
    
    protected $casts = [
        'date_time' => 'datetime'
    ];
    
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    
    public function materials()
    {
        return $this->hasMany(ClassMaterial::class, 'class_id');
    }
    
    public function session()
    {
        return $this->hasOne(ClassSession::class, 'class_id');
    }
}