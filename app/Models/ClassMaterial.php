<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassMaterial extends Model
{
    protected $fillable = [
        'class_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'material_type',
        'link_url',
        'link_title'
    ];
    
    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }
}