<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseEnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // No dummy course enrollments for production
        // Enrollments should be created by students
    }
}
