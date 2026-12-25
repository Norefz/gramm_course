# GramCourse

A digital learning platform built with Laravel for Rust, React, Inertia, Tailwind CSS, and MySQL.

## Run the application

Requirements: a Rust toolchain supported by this project, Node.js 22.18+ or 24.11+, and MySQL.

1. If `.env` does not exist, copy the example configuration:

   ```sh
   cp .env.example .env
   ```

2. Start MySQL and configure `DATABASE_URL` in `.env` to use the `db_course` database. Example for a local setup:

   ```env
   DB_CONNECTION=mysql
   DATABASE_URL=mysql://root@127.0.0.1:3306/db_course
   ```

   Create the `db_course` database first if it does not exist.

3. Run the migrations and seed local demo data:

   ```sh
   cargo run -- migrate
   cargo run -- db:seed
   ```

   The demo seeder only runs when `APP_ENV=local`. It is safe to run repeatedly and does not replace passwords for existing accounts.

4. Install frontend dependencies and start the application:

   ```sh
   npm ci
   npm run dev
   ```

   This starts the Laravel Rust server, queue worker, and Vite. Open [http://localhost:8000](http://localhost:8000). Press `Ctrl+C` to stop the processes.

Build frontend assets for production with:

```sh
npm run build
```

## Local demo accounts

Password for all demo accounts: `CourseDemo123!`.

| Role | Username | Demo data |
| --- | --- | --- |
| Student | `demo_student` | Enrolled in three courses |
| Teacher | `demo_teacher` | Owns four courses with lessons and schedules |
| Second teacher | `demo_teacher_other` | Owns a private course for checking access boundaries |
| Admin | `demo_admin` | Can manage all courses and lessons |

Public registration only allows the student and teacher roles. The seeder creates the admin account. Additional local admin credentials can be set with `ADMIN_USERNAME` and `ADMIN_PASSWORD` in `.env`.

## Features

- MySQL-backed course catalog with search and tag-based category filters.
- Course details, schedules, lessons, and simulated enrollment without a payment gateway.
- Course, lesson, and schedule CRUD for course-owning teachers and admins.
- Student, teacher, and admin dashboards.
- Admin activity feed for enrollments, new courses, and HTTP 5xx responses, with an error filter.
- Login, logout, and student or teacher registration.

## Role access

| Role | Access |
| --- | --- |
| Guest | Browse the catalog and course details; login is required to enroll or access lessons. |
| Student | View enrolled courses and their lessons. Cannot manage courses. |
| Teacher | Manage owned courses, lessons, and schedules; view students enrolled in owned courses. |
| Admin | View the dashboard and activity feed, filter HTTP 5xx errors, and manage all courses, lessons, and schedules. |

The API checks roles, course ownership, and enrollment. Access control does not rely only on frontend menus.

## Branches

- `main` contains the active Laravel Rust application.
- `oldweb` preserves the legacy PHP application.

## Local checks

```sh
npm run types:check
cargo check
```

## Project structure

- `src/http/handlers/` — API and authentication handlers.
- `src/routes/` — web and API route definitions.
- `database/migrations/` — MySQL migrations.
- `database/seeders/` — local demo accounts and data.
- `resources/js/pages/Welcome.tsx` — React/Inertia UI.
- `resources/css/app.css` — Tailwind CSS and GramCourse styles.
- `project-skills/` — project-specific Laravel Rust guides.
