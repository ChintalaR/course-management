# Course Management System

A **Course Management System** built using the Laravel framework.  
This project provides a structured approach to manage courses, users, and enrollments efficiently.

---

## 🧰 Technologies & Tools Used
- **Framework:** Laravel 12
- **Language:** PHP 8+
- **Frontend:** Bootstrap 5, Blade Templates
- **Backend:** PHP
- **Database:** MySQL
- **Package Manager:** Composer

---

## ✨ Features
- User authentication and role-based access control
- Manage Courses (create, update, delete)
- Manage Enrollments and Users
- Responsive Bootstrap UI
- Database migrations and seeders

---

## 🗂️ Modified / Custom Files

### Controllers
- `app/Http/Controllers/CourseController.php`
- `app/Http/Controllers/EnrollmentController.php`
- `app/Http/Controllers/UserController.php`

### Models
- `app/Models/Course.php`
- `app/Models/Enrollment.php`
- `app/Models/User.php`

### Migrations
- `database/migrations/0001_01_01_000000_create_users_table.php`
- `database/migrations/2025_10_20_060315_create_courses_table.php`
- `database/migrations/2025_10_20_060340_create_enrollments_table.php`

### Views
- `resources/views/*`

### Routes
- `routes/web.php`
---

## ⚙️ Requirements
Before running the project, ensure the following are installed:
- PHP 8.1 or higher  
- Composer  
- Database Service

---

## 🚀 Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/ChintalaR/course-management.git
   cd course-management
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Set environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure Database**
   - Update `.env` file with your database credentials

5. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```
   Visit [http://localhost:8000](http://localhost:8000)

---

## 📅 Last Updated
2025-10-25

---

## 🧾 License
This project is open-source and available under the [MIT License](LICENSE).