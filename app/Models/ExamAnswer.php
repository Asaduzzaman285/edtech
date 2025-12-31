<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAnswer extends Model
{
    protected $fillable = [
        'exam_submission_id',
        'exam_question_id',
        'typed_answer',
        'uploaded_answer_image',
        'marks_awarded',
        'remarks',
        'annotated_image',
        'selected_mcq_option_id'
    ];

    public function submission()
    {
        return $this->belongsTo(ExamSubmission::class, 'exam_submission_id');
    }

    public function question()
    {
        return $this->belongsTo(ExamQuestion::class, 'exam_question_id');
    }

    public function selectedMcqOption()
    {
        return $this->belongsTo(McqOption::class, 'selected_mcq_option_id');
    }
}