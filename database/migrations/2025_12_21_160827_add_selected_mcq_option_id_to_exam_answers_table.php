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
        Schema::table('exam_answers', function (Blueprint $table) {
            $table->unsignedBigInteger('selected_mcq_option_id')->nullable()->after('exam_question_id');
            $table->foreign('selected_mcq_option_id')->references('id')->on('mcq_options')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exam_answers', function (Blueprint $table) {
            $table->dropForeign(['selected_mcq_option_id']);
            $table->dropColumn('selected_mcq_option_id');
        });
    }
};
