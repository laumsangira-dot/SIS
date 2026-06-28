# Student Information System (SIS)

A modern, role-based web application designed for educational institutions to efficiently manage student information, course enrollments, attendance tracking, and academic performance grading. Built with **Laravel**, **Livewire 3**, and **Tailwind CSS**.

## ✨ Key Features

The system is structured around three core user roles, each with a dedicated portal and specific capabilities:

### 🛡️ Administrator Portal
- **Dashboard & Analytics**: High-level statistical overview of the institution.
- **User Management**: Create, view, and manage Lecturer and Student accounts.
- **Academic Structure**: Manage Departments, Programs, and Courses.
- **Course Assignment**: Assign lecturers to teach specific courses.
- **Reports**: Generate and export downloadable PDF reports (e.g., student attendance/grade summaries) using DomPDF.

### 👨‍🏫 Lecturer Portal
- **Teaching Overview**: Personalized dashboard highlighting today's classes and teaching load.
- **Course & Student Roster**: View assigned courses and enrolled students.
- **Attendance Tracking**: Intuitive interface for marking and managing daily student attendance.
- **Grade Entry**: Streamlined workflow for entering Continuous Assessment (CA) and Final Exam scores with automatic total and grade calculation.

### 🎓 Student Portal
- **Academic Dashboard**: Visual summary of GPA, enrolled credits, and overall attendance rate.
- **Course Enrollment**: Browse available courses and request enrollment (requires Admin approval).
- **My Results**: View graded assessments, course totals, and computed GPA.
- **Attendance History**: Track personal attendance records across all enrolled courses.
- **Profile Management**: Update contact information and manage passwords, featuring a modern UI with dynamic avatars.

## 🛠️ Technology Stack

- **Backend**: Laravel 11.x, PHP 8.2+
- **Frontend**: Livewire 3, Alpine.js, Tailwind CSS
- **Database**: SQLite (default for local) / MySQL / PostgreSQL
- **PDF Generation**: `barryvdh/laravel-dompdf`

## 🚀 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd student-information-system
   ```

2. **Install PHP Dependencies:**
   ```bash
   composer install
   ```

3. **Install Frontend Dependencies & Build:**
   ```bash
   npm install
   npm run build
   ```

4. **Environment Configuration:**
   Copy the example environment file and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Make sure your database connection settings in `.env` are configured properly (e.g., SQLite).*

5. **Run Migrations & Seed the Database:**
   This command will build the database schema and populate it with rich dummy data (departments, courses, 300 students, 12 lecturers, enrollments, attendance, and grades).
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Serve the Application:**
   ```bash
   php artisan serve
   ```
   You can now access the app at `http://localhost:8000`.

## 🔐 Default Test Credentials

The database seeder automatically creates the following test accounts. All passwords default to `password`.

| Role       | Email Address        | Password   |
|------------|----------------------|------------|
| **Admin**  | `admin@atc.edu`      | `password` |
| **Lecturer** | `lecturer@atc.edu`   | `password` |
| **Student** | `student@atc.edu`    | `password` |

*(Note: The seeder generates 300 unique students and 12 lecturers, so you can log in as any of the generated users by using their respective generated email addresses).*

## 🎨 UI/UX Notes
The application features a modern, clean, and responsive interface built entirely with utility classes (Tailwind CSS) and interactive components powered by Livewire, ensuring a SPA-like experience without the heavy JavaScript payload.
