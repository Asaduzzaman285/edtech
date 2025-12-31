<?php

namespace Database\Seeders;

use App\Models\CourseEnrollment;
use App\Models\EnrollmentDashboard;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // No dummy enrollments for production
        // Enrollments should be created by students
    }
}
