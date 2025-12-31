<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseUserDashboard;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DashboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // No dummy dashboard users for production
        // Dashboards should be created when students enroll
    }
}
