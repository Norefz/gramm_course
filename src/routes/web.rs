use laravel::http::middleware::PreventRequestForgery;
use laravel::prelude::*;

use crate::http::handlers::{auth, courses, dashboards, enrollments, lessons};

pub fn routes(route: &mut Router) {
    route.get("/", courses::index);
    route.post("/login", auth::login);
    route.post("/register", auth::register);
    route
        .post("/Api/login.php", auth::api_login)
        .without_middleware::<PreventRequestForgery>();
    route
        .post("/Api/register.php", auth::api_register)
        .without_middleware::<PreventRequestForgery>();
    route.post("/logout", auth::logout);
    route.get("/api/me", auth::current_user);
    route.get("/api/courses", courses::api_index);
    route.get("/api/courses/{id}", courses::show);
    route.get("/api/teachers", courses::teachers);
    route.post("/api/courses", courses::store);
    route.put("/api/courses/{id}", courses::update);
    route.delete("/api/courses/{id}", courses::destroy);
    route.get("/api/courses/{course_id}/lessons", lessons::index);
    route.get("/api/courses/{course_id}/schedule", lessons::schedule);
    route.post("/api/lessons", lessons::store);
    route.put("/api/lessons/{id}", lessons::update);
    route.delete("/api/lessons/{id}", lessons::destroy);
    route.put("/api/courses/{course_id}/schedule", lessons::save_schedule);
    route.get("/api/my-courses", enrollments::index);
    route.post("/api/enrollments", enrollments::store);
    route.get("/api/dashboard/student", dashboards::student);
    route.get("/api/dashboard/teacher", dashboards::teacher);
    route.get("/api/dashboard/teacher/students", dashboards::teacher_students);
    route.get("/api/dashboard/admin", dashboards::admin);

    route.fallback(async || laravel::abort(404));
}
