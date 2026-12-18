use laravel::db;
use laravel::prelude::*;
use serde_json::{Value, json};

use crate::models::User;

pub async fn student(Authenticated(user): Authenticated<User>) -> laravel::Result<Json<Value>> {
    if user.role != "student" {
        return Err(laravel::abort(403));
    }
    let rows = db::query!("SELECT c.id, c.title, c.thumbnail, CAST(c.price AS DOUBLE) AS price, l.schedule_day, l.schedule_time FROM enrolled_courses e JOIN courses c ON c.id = e.course_id LEFT JOIN course_lessons l ON l.course_id = c.id WHERE e.user_id = {user.id} ORDER BY e.purchase_date DESC").select().await?;
    let courses = rows.into_iter().map(|row| json!({
        "id": row.try_get::<i64>("id").unwrap_or_default(), "title": row.try_get::<String>("title").unwrap_or_default(),
        "thumbnail": row.try_get::<String>("thumbnail").unwrap_or_default(), "price": row.try_get::<f64>("price").unwrap_or_default(),
        "schedule_day": row.try_get::<Option<String>>("schedule_day").unwrap_or_default(), "schedule_time": row.try_get::<Option<String>>("schedule_time").unwrap_or_default(),
    })).collect::<Vec<Value>>();
    Ok(Json(json!({ "username": user.username, "courses": courses })))
}

pub async fn teacher(Authenticated(user): Authenticated<User>) -> laravel::Result<Json<Value>> {
    if user.role != "teacher" {
        return Err(laravel::abort(403));
    }
    let rows = db::query!("SELECT c.id, c.title, CAST(c.price AS DOUBLE) AS price, l.schedule_day, l.schedule_time, (SELECT COUNT(*) FROM enrolled_courses e WHERE e.course_id = c.id) AS students FROM teachers t JOIN courses c ON c.teacher_id = t.id LEFT JOIN course_lessons l ON l.course_id = c.id WHERE t.user_id = {user.id} ORDER BY c.created_at DESC").select().await?;
    let courses = rows.into_iter().map(|row| json!({
        "id": row.try_get::<i64>("id").unwrap_or_default(), "title": row.try_get::<String>("title").unwrap_or_default(),
        "price": row.try_get::<f64>("price").unwrap_or_default(), "students": row.try_get::<i64>("students").unwrap_or_default(),
        "schedule_day": row.try_get::<Option<String>>("schedule_day").unwrap_or_default(), "schedule_time": row.try_get::<Option<String>>("schedule_time").unwrap_or_default(),
    })).collect::<Vec<Value>>();
    Ok(Json(json!({ "username": user.username, "courses": courses })))
}

pub async fn teacher_students(Authenticated(user): Authenticated<User>) -> laravel::Result<Json<Value>> {
    if user.role != "teacher" {
        return Err(laravel::abort(403));
    }
    let rows = db::query!("SELECT u.username AS student, c.title AS course, e.purchase_date FROM enrolled_courses e JOIN users u ON u.id = e.user_id JOIN courses c ON c.id = e.course_id JOIN teachers t ON t.id = c.teacher_id WHERE t.user_id = {user.id} ORDER BY e.purchase_date DESC").select().await?;
    let students = rows
        .into_iter()
        .map(|row| {
            json!({
                "student": row.try_get::<String>("student").unwrap_or_default(),
                "course": row.try_get::<String>("course").unwrap_or_default(),
                "purchase_date": row.try_get::<String>("purchase_date").unwrap_or_default(),
            })
        })
        .collect::<Vec<Value>>();
    Ok(Json(json!({ "students": students })))
}

pub async fn admin(Authenticated(user): Authenticated<User>) -> laravel::Result<Json<Value>> {
    if user.role != "admin" {
        return Err(laravel::abort(403));
    }
    let counts = db::query!("SELECT (SELECT COUNT(*) FROM users) AS users, (SELECT COUNT(*) FROM users WHERE role = 'student') AS students, (SELECT COUNT(*) FROM teachers) AS teachers, (SELECT COUNT(*) FROM courses) AS courses, (SELECT COUNT(*) FROM enrolled_courses) AS enrollments").select_one().await?.or_abort(500)?;
    let recent = db::query!("SELECT u.username AS student, c.title AS course, e.purchase_date FROM enrolled_courses e JOIN users u ON u.id = e.user_id JOIN courses c ON c.id = e.course_id ORDER BY e.purchase_date DESC LIMIT 10").select().await?;
    let activity = recent.into_iter().map(|row| json!({
        "student": row.try_get::<String>("student").unwrap_or_default(), "course": row.try_get::<String>("course").unwrap_or_default(),
        "purchase_date": row.try_get::<String>("purchase_date").unwrap_or_default(),
    })).collect::<Vec<Value>>();
    let schedule_rows = db::query!("SELECT c.title AS course, u.username AS teacher, l.schedule_day AS day, l.schedule_time AS time FROM courses c JOIN teachers t ON t.id = c.teacher_id JOIN users u ON u.id = t.user_id JOIN course_lessons l ON l.course_id = c.id WHERE l.schedule_day IS NOT NULL AND l.schedule_time IS NOT NULL ORDER BY CASE l.schedule_day WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 WHEN 'Minggu' THEN 7 ELSE 8 END, l.schedule_time, c.title").select().await?;
    let schedules = schedule_rows.into_iter().map(|row| json!({
        "course": row.try_get::<String>("course").unwrap_or_default(), "teacher": row.try_get::<String>("teacher").unwrap_or_default(),
        "day": row.try_get::<Option<String>>("day").unwrap_or_default(), "time": row.try_get::<Option<String>>("time").unwrap_or_default(),
    })).collect::<Vec<Value>>();
    let course_rows = db::query!("SELECT id, title, thumbnail, description, CAST(price AS DOUBLE) AS price, CAST(rating AS DOUBLE) AS rating, tags FROM courses ORDER BY created_at DESC").select().await?;
    let courses = course_rows.into_iter().map(|row| json!({
        "id": row.try_get::<i64>("id").unwrap_or_default(), "title": row.try_get::<String>("title").unwrap_or_default(),
        "thumbnail": row.try_get::<String>("thumbnail").unwrap_or_default(), "description": row.try_get::<String>("description").unwrap_or_default(),
        "price": row.try_get::<f64>("price").unwrap_or_default(), "rating": row.try_get::<f64>("rating").unwrap_or_default(),
        "tags": row.try_get::<Option<String>>("tags").unwrap_or_default(),
    })).collect::<Vec<Value>>();
    Ok(Json(json!({ "counts": {
        "users": counts.try_get::<i64>("users")?, "students": counts.try_get::<i64>("students")?, "teachers": counts.try_get::<i64>("teachers")?,
        "courses": counts.try_get::<i64>("courses")?, "enrollments": counts.try_get::<i64>("enrollments")?,
    }, "recent_enrollments": activity, "schedules": schedules, "courses": courses })))
}
