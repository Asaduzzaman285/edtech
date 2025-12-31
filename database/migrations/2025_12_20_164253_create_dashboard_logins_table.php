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
        Schema::create('dashboard_logins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_user_dashboard_id');
            $table->timestamp('login_time')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('device_info')->nullable();
            $table->timestamps();
            
            $table->foreign('course_user_dashboard_id')->references('id')->on('course_user_dashboards')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_logins');
    }
};
