use laravel::auth::Auth;
use laravel::db;
use laravel::prelude::*;
use serde_json::{Value, json};

use crate::models::User;

pub async fn index(auth: Auth<User>, Params(course_id): Params<i64>) -> laravel::Result<Json<Value>> {
    let user = auth.user().await?.ok_or_else(|| laravel::abort(401))?;
    let allowed = if user.role == "admin" {
        true
    } else if user.role == "teacher" {
        can_manage_course(user.id, &user.role, course_id).await?
    } else if user.role == "student" {
        db::query!("SELECT id FROM enrolled_courses WHERE user_id = {user.id} AND course_id = {course_id}")
            .select_one()
            .await?
            .is_some()
    } else {
        false
    };
    if !allowed {
        return Err(laravel::abort(403));
    }
    let rows = db::query!("SELECT id, lesson_title, lesson_description, lesson_material, video_url, order_no FROM course_contents WHERE course_id = {course_id} ORDER BY order_no, id").select().await?;
    let lessons = rows
        .into_iter()
        .map(|row| {
            json!({
                "id": row.try_get::<i64>("id").unwrap_or_default(),
                "title": row.try_get::<String>("lesson_title").unwrap_or_default(),
                "description": row.try_get::<String>("lesson_description").unwrap_or_default(),
                "material": row.try_get::<String>("lesson_material").unwrap_or_default(),
                "video_url": row.try_get::<Option<String>>("video_url").unwrap_or_default(),
                "order": row.try_get::<i32>("order_no").unwrap_or_default(),
            })
        })
        .collect::<Vec<Value>>();
    Ok(Json(json!({ "data": lessons })))
}

pub async fn schedule(Params(course_id): Params<i64>) -> laravel::Result<Json<Value>> {
    let row = db::query!("SELECT long_description, what_you_learn, schedule_day, schedule_time FROM course_lessons WHERE course_id = {course_id}").select_one().await?;
    let Some(row) = row else {
        return Ok(Json(json!({ "data": null })));
    };
    Ok(Json(json!({ "data": {
        "description": row.try_get::<Option<String>>("long_description")?,
        "what_you_learn": row.try_get::<Option<String>>("what_you_learn")?,
        "day": row.try_get::<Option<String>>("schedule_day")?,
        "time": row.try_get::<Option<String>>("schedule_time")?,
    }})))
}

#[laravel::input]
#[validate(authenticated)]
pub struct StoreLesson {
    #[validate(required)]
    course_id: i64,
    #[validate(required, max_length(200))]
    title: String,
    #[validate(required)]
    description: String,
    #[validate(required)]
    material: String,
    video_url: Option<String>,
    #[validate(required, min_value(1))]
    order: i32,
}

#[laravel::input]
#[validate(authenticated)]
pub struct ScheduleInput {
    #[validate(required, min_value(1))]
    course_id: i64,
    #[validate(required)]
    day: String,
    #[validate(required)]
    time: String,
    description: Option<String>,
    what_you_learn: Option<String>,
}

pub async fn save_schedule(
    Authenticated(user): Authenticated<User>,
    Valid(form): Valid<ScheduleInput>,
) -> laravel::Result<Redirect> {
    if !can_manage_course(user.id, &user.role, form.course_id).await? {
        return Err(laravel::abort(403));
    }
    db::query!("INSERT INTO course_lessons (course_id, long_description, what_you_learn, schedule_day, schedule_time, created_at, updated_at) VALUES ({form.course_id}, {form.description}, {form.what_you_learn}, {form.day}, {form.time}, NOW(), NOW()) ON DUPLICATE KEY UPDATE long_description = VALUES(long_description), what_you_learn = VALUES(what_you_learn), schedule_day = VALUES(schedule_day), schedule_time = VALUES(schedule_time), updated_at = NOW()").insert().await?;
    Ok(Redirect::to("/"))
}

pub async fn store(
    Authenticated(user): Authenticated<User>,
    Valid(form): Valid<StoreLesson>,
) -> laravel::Result<Redirect> {
    if !can_manage_course(user.id, &user.role, form.course_id).await? {
        return Err(laravel::abort(403));
    }
    db::query!("INSERT INTO course_contents (course_id, lesson_title, lesson_description, lesson_material, video_url, order_no, created_at, updated_at) VALUES ({form.course_id}, {form.title}, {form.description}, {form.material}, {form.video_url}, {form.order}, NOW(), NOW())").insert().await?;
    Ok(Redirect::to("/"))
}

pub async fn update(
    Authenticated(user): Authenticated<User>,
    Params(id): Params<i64>,
    Valid(form): Valid<StoreLesson>,
) -> laravel::Result<Redirect> {
    let lesson = db::query!("SELECT course_id FROM course_contents WHERE id = {id}")
        .select_one()
        .await?
        .or_abort(404)?;
    let course_id = lesson.try_get::<i64>("course_id")?;
    if course_id != form.course_id || !can_manage_course(user.id, &user.role, course_id).await? {
        return Err(laravel::abort(403));
    }
    db::query!("UPDATE course_contents SET lesson_title = {form.title}, lesson_description = {form.description}, lesson_material = {form.material}, video_url = {form.video_url}, order_no = {form.order}, updated_at = NOW() WHERE id = {id}").update().await?;
    Ok(Redirect::to("/"))
}

pub async fn destroy(Authenticated(user): Authenticated<User>, Params(id): Params<i64>) -> laravel::Result<Redirect> {
    let lesson = db::query!("SELECT course_id FROM course_contents WHERE id = {id}")
        .select_one()
        .await?
        .or_abort(404)?;
    let course_id = lesson.try_get::<i64>("course_id")?;
    if !can_manage_course(user.id, &user.role, course_id).await? {
        return Err(laravel::abort(403));
    }
    db::query!("DELETE FROM course_contents WHERE id = {id}")
        .delete()
        .await?;
    Ok(Redirect::to("/"))
}

pub(crate) async fn can_manage_course(user_id: u64, role: &str, course_id: i64) -> laravel::Result<bool> {
    if role == "admin" {
        return Ok(true);
    }
    if role != "teacher" {
        return Ok(false);
    }
    let row = db::query!("SELECT t.id FROM teachers t JOIN courses c ON c.teacher_id = t.id WHERE t.user_id = {user_id} AND c.id = {course_id}").select_one().await?;
    Ok(row.is_some())
}
