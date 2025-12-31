# EdTech Platform

A complete Laravel-based EdTech platform with a public landing page and an admin panel for course management.

## Features

### Public Landing Page
- Responsive design using Bootstrap and TailwindCSS
- Hero section with call-to-action
- About section
- Features/services section
- Courses display
- Contact form with database storage
- Course enrollment system
- Course-specific user dashboards

### Admin Panel
- Secure login with fixed credentials (admin/password123)
- Dashboard with statistics
- Full CRUD functionality for courses
- View contact messages
- Manage course dashboard users
- Track dashboard login history
- Responsive design

## Technologies Used

- **Backend**: Laravel 12, PHP 8.4
- **Database**: MySQL
- **Frontend**: HTML, Bootstrap 5, TailwindCSS, jQuery
- **Authentication**: Session-based with hardcoded credentials

## Installation

1. Clone the repository
2. Navigate to the project directory:
   ```
   cd edtech-platform
   ```

3. Install PHP dependencies:
   ```
   composer install
   ```

4. Create a MySQL database named `edtech_platform`

5. Copy the `.env.example` file to `.env` and configure your database settings:
   ```
   cp .env.example .env
   ```

6. Generate application key:
   ```
   php artisan key:generate
   ```

7. Run database migrations:
   ```
   php artisan migrate
   ```

8. Seed the database:
   ```
   php artisan db:seed
   ```

9. Start the development server:
   ```
   php artisan serve
   ```

10. Visit `http://localhost:8000` in your browser

## Admin Access

To access the admin panel:
- URL: `http://localhost:8000/admin/login`
- Email: `admin@example.com`
- Password: `Admin@123`

## Project Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── AuthController.php
│       ├── ContactController.php
│       ├── CourseController.php
│       ├── HomeController.php
│       ├── AdminController.php
│       ├── DashboardController.php
│       └── AdminDashboardController.php
├── Models/
│   ├── AdminUser.php
│   ├── ContactMessage.php
│   ├── Course.php
│   ├── CourseUserDashboard.php
│   └── DashboardLogin.php
config/
database/
├── migrations/
└── seeders/
resources/
├── views/
│   ├── layouts/
│   ├── auth/
│   ├── admin/
│   │   └── courses/
│   └── home.blade.php
routes/
```

## Database Schema

### Courses Table
- id (primary key)
- title (string)
- description (text, nullable)
- price (decimal, nullable)
- image (string, nullable)
- is_active (boolean, default: true)
- timestamps

### Course Enrollments Table
- id (primary key)
- course_id (foreign key to courses)
- father_name (nullable string)
- mother_name (nullable string)
- parent_phone (nullable string)
- personal_phone (nullable string)
- school_name (nullable string)
- roll_number (nullable string)
- payment_method (nullable enum/string)
- payment_number (nullable string)
- transaction_id (nullable string)
- timestamps

### Course User Dashboards Table
- id (primary key)
- course_id (foreign key to courses)
- login_link (unique string)
- username (unique string)
- password (string)
- timestamps

### Dashboard Logins Table
- id (primary key)
- course_user_dashboard_id (foreign key to course_user_dashboards)
- login_time (timestamp, nullable)
- ip_address (nullable string)
- device_info (nullable string)
- timestamps

### Contact Messages Table
- id (primary key)
- name (string)
- email (string)
- subject (string, nullable)
- message (text)
- timestamps

### Admin Users Table
- id (primary key)
- username (string, unique)
- password (string)
- name (string)
- timestamps

## API Endpoints

### Public Endpoints
- `GET /` - Landing page
- `POST /contact` - Submit contact form
- `GET /dashboard/{login_link}/login` - Dashboard login form
- `POST /dashboard/{login_link}/login` - Authenticate dashboard user
- `GET /dashboard/{login_link}` - Dashboard home (requires authentication)
- `POST /dashboard/logout` - Logout from dashboard

### Admin Endpoints
- `GET /admin/login` - Admin login page
- `POST /admin/login` - Authenticate admin
- `POST /admin/logout` - Logout admin
- `GET /admin/dashboard` - Admin dashboard (requires authentication)
- `GET /admin/courses` - List all courses (requires authentication)
- `GET /admin/courses/create` - Create new course form (requires authentication)
- `POST /admin/courses` - Store new course (requires authentication)
- `GET /admin/courses/{id}/edit` - Edit course form (requires authentication)
- `PUT/PATCH /admin/courses/{id}` - Update course (requires authentication)
- `DELETE /admin/courses/{id}` - Delete course (requires authentication)
- `GET /admin/messages` - View contact messages (requires authentication)
- `GET /courses/{id}/enroll` - Show course enrollment form
- `POST /courses/{id}/enroll` - Submit course enrollment
- `GET /admin/course/{id}/dashboards` - List dashboard users for a course
- `POST /admin/course/{id}/dashboard-user` - Create dashboard user for a course
- `GET /admin/dashboard-users/{id}` - View dashboard user details
- `GET /admin/dashboard-logins` - View all dashboard login logs

## License

This project is open-source and available under the MIT License.