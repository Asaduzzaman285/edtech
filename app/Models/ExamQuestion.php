<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    protected $fillable = [
        'exam_id',
        'question_title',
        'question_text',
        'question_image',
        'marks',
        'answer_type',
        'question_order'
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function mcqOptions()
    {
        return $this->hasMany(McqOption::class, 'exam_question_id');
    }
}