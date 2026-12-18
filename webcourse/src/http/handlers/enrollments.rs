use laravel::db;
use laravel::prelude::*;
use serde_json::{Value, json};

use crate::models::User;

#[laravel::input]
#[validate(authenticated)]
pub struct Enroll {
    #[validate(required, min_value(1))]
    course_id: i64,
    payment_method: Option<String>,
}

pub async fn index(Authenticated(user): Authenticated<User>) -> laravel::Result<Json<Value>> {
    if user.role != "student" {
        return Err(laravel::abort(403));
    }
    let rows = db::query!("SELECT c.id, c.title, c.description, c.thumbnail, CAST(c.price AS DOUBLE) AS price, l.schedule_day, l.schedule_time FROM enrolled_courses e JOIN courses c ON c.id = e.course_id LEFT JOIN course_lessons l ON l.course_id = c.id WHERE e.user_id = {user.id} ORDER BY e.purchase_date DESC").select().await?;
    let data = rows
        .into_iter()
        .map(|row| {
            json!({
                "id": row.try_get::<i64>("id").unwrap_or_default(),
                "title": row.try_get::<String>("title").unwrap_or_default(),
                "description": row.try_get::<String>("description").unwrap_or_default(),
                "thumbnail": row.try_get::<String>("thumbnail").unwrap_or_default(),
                "price": row.try_get::<f64>("price").unwrap_or_default(),
                "schedule_day": row.try_get::<Option<String>>("schedule_day").unwrap_or_default(),
                "schedule_time": row.try_get::<Option<String>>("schedule_time").unwrap_or_default(),
            })
        })
        .collect::<Vec<Value>>();
    Ok(Json(json!({ "data": data })))
}

pub async fn store(Authenticated(user): Authenticated<User>, Valid(form): Valid<Enroll>) -> laravel::Result<Redirect> {
    if user.role != "student" {
        return Err(laravel::abort(403));
    }
    let course_id = form.course_id;
    let _payment_method = form.payment_method;
    let exists = db::query!("SELECT id FROM courses WHERE id = {course_id}")
        .select_one()
        .await?;
    if exists.is_none() {
        return Err(laravel::abort(404));
    }
    let already = db::query!("SELECT id FROM enrolled_courses WHERE user_id = {user.id} AND course_id = {course_id}")
        .select_one()
        .await?;
    if already.is_none() {
        db::query!(
            "INSERT INTO enrolled_courses (user_id, course_id, purchase_date) VALUES ({user.id}, {course_id}, NOW())"
        )
        .insert()
        .await?;
    }
    Ok(Redirect::to("/"))
}
