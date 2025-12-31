<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exam_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_submission_id');
            $table->unsignedBigInteger('exam_question_id');
            $table->text('typed_answer')->nullable();
            $table->string('uploaded_answer_image')->nullable();
            $table->integer('marks_awarded')->nullable();
            $table->text('remarks')->nullable();
            $table->string('annotated_image')->nullable();
            $table->timestamps();
            
            $table->foreign('exam_submission_id')->references('id')->on('exam_submissions')->onDelete('cascade');
            $table->foreign('exam_question_id')->references('id')->on('exam_questions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_answers');
    }
};