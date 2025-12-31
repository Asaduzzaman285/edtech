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
        Schema::table('class_materials', function (Blueprint $table) {
            $table->string('material_type')->default('file'); // 'file' for uploaded files, 'link' for external links
            $table->string('link_url')->nullable(); // For storing Google Drive or other external links
            $table->string('link_title')->nullable(); // For storing title of the external link
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('class_materials', function (Blueprint $table) {
            $table->dropColumn(['material_type', 'link_url', 'link_title']);
        });
    }
};
