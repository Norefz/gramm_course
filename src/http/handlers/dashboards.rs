use laravel::db;
use laravel::prelude::*;
use serde_json::{Value, json};

use crate::models::User;

pub async fn student(Authenticated(user): Authenticated<User>) -> laravel::Result<Json<Value>> {
    if user.role != "student" {
        return Err(laravel::abort(403));
    }
    let rows = db::query!("SELECT c.id, c.title, c.thumbnail, CAST(c.price AS DOUBLE) AS price, (SELECT COUNT(*) FROM course_contents cc WHERE cc.course_id = c.id) AS lessons FROM enrolled_courses e JOIN courses c ON c.id = e.course_id WHERE e.user_id = {user.id} ORDER BY e.purchase_date DESC").select().await?;
    let courses = rows.into_iter().map(|row| json!({
        "id": row.try_get::<i64>("id").unwrap_or_default(), "title": row.try_get::<String>("title").unwrap_or_default(),
        "thumbnail": row.try_get::<String>("thumbnail").unwrap_or_default(), "price": row.try_get::<f64>("price").unwrap_or_default(),
        "lessons": row.try_get::<i64>("lessons").unwrap_or_default(),
    })).collect::<Vec<Value>>();
    Ok(Json(json!({ "username": user.username, "courses": courses })))
}

pub async fn teacher(Authenticated(user): Authenticated<User>) -> laravel::Result<Json<Value>> {
    if user.role != "teacher" {
        return Err(laravel::abort(403));
    }
    let rows = db::query!("SELECT c.id, c.title, c.description, c.thumbnail, c.tags, CAST(c.rating AS DOUBLE) AS rating, CAST(c.price AS DOUBLE) AS price, (SELECT COUNT(*) FROM enrolled_courses e WHERE e.course_id = c.id) AS students, (SELECT COUNT(*) FROM course_contents cc WHERE cc.course_id = c.id) AS lessons FROM teachers t JOIN courses c ON c.teacher_id = t.id WHERE t.user_id = {user.id} ORDER BY c.created_at DESC").select().await?;
    let courses = rows.into_iter().map(|row| json!({
        "id": row.try_get::<i64>("id").unwrap_or_default(), "title": row.try_get::<String>("title").unwrap_or_default(),
        "description": row.try_get::<String>("description").unwrap_or_default(), "rating": row.try_get::<f64>("rating").unwrap_or_default(),
        "thumbnail": row.try_get::<Option<String>>("thumbnail").unwrap_or_default(), "tags": row.try_get::<Option<String>>("tags").unwrap_or_default(),
        "price": row.try_get::<f64>("price").unwrap_or_default(), "students": row.try_get::<i64>("students").unwrap_or_default(),
        "lessons": row.try_get::<i64>("lessons").unwrap_or_default(),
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
    let enrollment_rows = db::query!("SELECT u.username AS student, c.title AS course, tu.username AS teacher, e.purchase_date FROM enrolled_courses e JOIN users u ON u.id = e.user_id JOIN courses c ON c.id = e.course_id LEFT JOIN teachers t ON t.id = c.teacher_id LEFT JOIN users tu ON tu.id = t.user_id ORDER BY e.id DESC").select().await?;
    let enrollments = enrollment_rows.into_iter().map(|row| json!({
        "student": row.try_get::<String>("student").unwrap_or_default(), "course": row.try_get::<String>("course").unwrap_or_default(),
        "teacher": row.try_get::<Option<String>>("teacher").unwrap_or_default(), "purchase_date": row.try_get::<String>("purchase_date").unwrap_or_default(),
    })).collect::<Vec<Value>>();
    let activity_rows = db::query!("SELECT activity.name, activity.course, activity.activity_time, activity.activity_type, activity.request_id FROM (SELECT u.username AS name, c.title AS course, e.purchase_date AS activity_time, 'student' AS activity_type, NULL AS request_id FROM enrolled_courses e JOIN users u ON u.id = e.user_id JOIN courses c ON c.id = e.course_id UNION ALL SELECT u.username AS name, c.title AS course, c.created_at AS activity_time, 'teacher' AS activity_type, NULL AS request_id FROM courses c LEFT JOIN teachers t ON t.id = c.teacher_id LEFT JOIN users u ON u.id = t.user_id UNION ALL SELECT 'Server' AS name, CONCAT(method, ' ', path, ' · HTTP ', status) AS course, created_at AS activity_time, 'error' AS activity_type, request_id FROM application_error_logs) activity ORDER BY activity.activity_time DESC LIMIT 100").select().await?;
    let activities = activity_rows.into_iter().map(|row| json!({
        "name": row.try_get::<Option<String>>("name").unwrap_or_default(), "course": row.try_get::<String>("course").unwrap_or_default(),
        "activity_time": row.try_get::<String>("activity_time").unwrap_or_default(), "activity_type": row.try_get::<String>("activity_type").unwrap_or_default(),
        "request_id": row.try_get::<Option<String>>("request_id").unwrap_or_default(),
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
    }, "enrollments": enrollments, "recent_activities": activities, "courses": courses })))
}
