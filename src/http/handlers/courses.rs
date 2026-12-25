use laravel::auth::Auth;
use laravel::db;
use laravel::inertia::{self, Page, props};
use laravel::prelude::*;
use serde_json::{Value, json};

pub async fn index() -> laravel::Result<Page> {
    let rows = db::query!("SELECT c.id, c.title, c.description, c.thumbnail, CAST(c.rating AS DOUBLE) AS rating, CAST(c.price AS DOUBLE) AS price, c.tags, u.username AS teacher, l.what_you_learn, l.schedule_day, l.schedule_time, (SELECT GROUP_CONCAT(cc.lesson_title ORDER BY cc.order_no SEPARATOR '||') FROM course_contents cc WHERE cc.course_id = c.id) AS lesson_titles FROM courses c LEFT JOIN teachers t ON t.id = c.teacher_id LEFT JOIN users u ON u.id = t.user_id LEFT JOIN course_lessons l ON l.course_id = c.id ORDER BY c.created_at DESC")
        .select().await?;
    let courses = rows
        .into_iter()
        .map(|row| {
            json!({
                "id": row.try_get::<i64>("id").unwrap_or_default(),
                "title": row.try_get::<String>("title").unwrap_or_default(),
                "description": row.try_get::<String>("description").unwrap_or_default(),
                "thumbnail": row.try_get::<String>("thumbnail").unwrap_or_default(),
                "rating": row.try_get::<f64>("rating").unwrap_or_default(),
                "price": row.try_get::<f64>("price").unwrap_or_default(),
                "tags": row.try_get::<Option<String>>("tags").unwrap_or_default(),
                "teacher": row.try_get::<Option<String>>("teacher").unwrap_or_default(),
                "what_you_learn": row.try_get::<Option<String>>("what_you_learn").unwrap_or_default(),
                "schedule_day": row.try_get::<Option<String>>("schedule_day").unwrap_or_default(),
                "schedule_time": row.try_get::<Option<String>>("schedule_time").unwrap_or_default(),
                "lesson_titles": row.try_get::<Option<String>>("lesson_titles").unwrap_or_default(),
            })
        })
        .collect::<Vec<Value>>();
    Ok(inertia::render(
        "Welcome",
        props! { laravelVersion => laravel::VERSION, courses },
    ))
}

pub async fn api_index() -> laravel::Result<Json<Value>> {
    let rows = db::query!("SELECT c.id, c.title, c.description, c.thumbnail, CAST(c.rating AS DOUBLE) AS rating, CAST(c.price AS DOUBLE) AS price, c.tags, u.username AS teacher, l.what_you_learn, l.schedule_day, l.schedule_time, (SELECT GROUP_CONCAT(cc.lesson_title ORDER BY cc.order_no SEPARATOR '||') FROM course_contents cc WHERE cc.course_id = c.id) AS lesson_titles FROM courses c LEFT JOIN teachers t ON t.id = c.teacher_id LEFT JOIN users u ON u.id = t.user_id LEFT JOIN course_lessons l ON l.course_id = c.id ORDER BY c.created_at DESC")
        .select().await?;
    let courses = rows
        .into_iter()
        .map(|row| {
            json!({
                "id": row.try_get::<i64>("id").unwrap_or_default(),
                "title": row.try_get::<String>("title").unwrap_or_default(),
                "description": row.try_get::<String>("description").unwrap_or_default(),
                "thumbnail": row.try_get::<String>("thumbnail").unwrap_or_default(),
                "rating": row.try_get::<f64>("rating").unwrap_or_default(),
                "price": row.try_get::<f64>("price").unwrap_or_default(),
                "tags": row.try_get::<Option<String>>("tags").unwrap_or_default(),
                "teacher": row.try_get::<Option<String>>("teacher").unwrap_or_default(),
                "what_you_learn": row.try_get::<Option<String>>("what_you_learn").unwrap_or_default(),
                "schedule_day": row.try_get::<Option<String>>("schedule_day").unwrap_or_default(),
                "schedule_time": row.try_get::<Option<String>>("schedule_time").unwrap_or_default(),
                "lesson_titles": row.try_get::<Option<String>>("lesson_titles").unwrap_or_default(),
            })
        })
        .collect::<Vec<Value>>();
    Ok(Json(json!({ "data": courses })))
}

pub async fn show(auth: Auth<crate::models::User>, Params(id): Params<i64>) -> laravel::Result<Json<Value>> {
    let user = auth.user().await?;
    let can_manage = match user.as_ref() {
        Some(user) if user.role == "admin" => true,
        Some(user) if user.role == "teacher" => {
            crate::http::handlers::lessons::can_manage_course(user.id, &user.role, id).await?
        }
        _ => false,
    };
    let row = db::query!("SELECT c.id, c.teacher_id, c.title, c.description, c.thumbnail, CAST(c.rating AS DOUBLE) AS rating, CAST(c.price AS DOUBLE) AS price, c.tags, u.username AS teacher, t.photo AS teacher_photo, l.long_description, l.what_you_learn, l.schedule_day, l.schedule_time FROM courses c LEFT JOIN teachers t ON t.id = c.teacher_id LEFT JOIN users u ON u.id = t.user_id LEFT JOIN course_lessons l ON l.course_id = c.id WHERE c.id = {id}")
        .select_one().await?.or_abort(404)?;
    Ok(Json(json!({
        "id": row.try_get::<i64>("id")?, "teacher_id": row.try_get::<Option<i64>>("teacher_id")?, "title": row.try_get::<String>("title")?, "can_manage": can_manage,
        "description": row.try_get::<String>("description")?, "thumbnail": row.try_get::<String>("thumbnail")?,
        "rating": row.try_get::<f64>("rating")?, "price": row.try_get::<f64>("price")?,
        "tags": row.try_get::<Option<String>>("tags")?, "teacher": row.try_get::<Option<String>>("teacher")?,
        "teacher_photo": row.try_get::<Option<String>>("teacher_photo")?,
        "long_description": row.try_get::<Option<String>>("long_description")?,
        "what_you_learn": row.try_get::<Option<String>>("what_you_learn")?,
        "schedule_day": row.try_get::<Option<String>>("schedule_day")?, "schedule_time": row.try_get::<Option<String>>("schedule_time")?
    })))
}

pub async fn teachers(Authenticated(user): Authenticated<crate::models::User>) -> laravel::Result<Json<Value>> {
    if user.role != "admin" {
        return Err(laravel::abort(403));
    }
    let rows =
        db::query!("SELECT t.id, u.username FROM teachers t JOIN users u ON u.id = t.user_id ORDER BY u.username")
            .select()
            .await?;
    let teachers = rows.into_iter().map(|row| json!({ "id": row.try_get::<i64>("id").unwrap_or_default(), "username": row.try_get::<String>("username").unwrap_or_default() })).collect::<Vec<Value>>();
    Ok(Json(json!({ "data": teachers })))
}

#[laravel::input]
#[validate(authenticated)]
pub struct CourseInput {
    #[validate(required, max_length(200))]
    title: String,
    #[validate(required)]
    thumbnail: String,
    #[validate(required)]
    description: String,
    #[validate(required, min_value(0))]
    price: i64,
    #[validate(required, min_value(1), max_value(5))]
    rating: f64,
    tags: Option<String>,
    teacher_id: Option<i64>,
}

pub async fn store(
    Authenticated(user): Authenticated<crate::models::User>,
    Valid(form): Valid<CourseInput>,
) -> laravel::Result<Redirect> {
    let teacher_id = if user.role == "admin" {
        form.teacher_id
    } else if user.role == "teacher" {
        Some(
            db::query!("SELECT id FROM teachers WHERE user_id = {user.id}")
                .select_one()
                .await?
                .or_abort(403)?
                .try_get::<i64>("id")?,
        )
    } else {
        return Err(laravel::abort(403));
    };
    db::query!("INSERT INTO courses (teacher_id, title, thumbnail, description, price, rating, tags, created_at, updated_at) VALUES ({teacher_id}, {form.title}, {form.thumbnail}, {form.description}, {form.price}, {form.rating}, {form.tags}, NOW(), NOW())").insert().await?;
    Ok(Redirect::to("/"))
}

pub async fn update(
    Authenticated(user): Authenticated<crate::models::User>,
    Params(id): Params<i64>,
    Valid(form): Valid<CourseInput>,
) -> laravel::Result<Redirect> {
    if !can_manage(user.id, &user.role, id).await? {
        return Err(laravel::abort(403));
    }
    let teacher_id = if user.role == "admin" { form.teacher_id } else { None };
    if user.role == "admin" {
        db::query!("UPDATE courses SET teacher_id = {teacher_id}, title = {form.title}, thumbnail = {form.thumbnail}, description = {form.description}, price = {form.price}, rating = {form.rating}, tags = {form.tags}, updated_at = NOW() WHERE id = {id}").update().await?;
    } else {
        db::query!("UPDATE courses SET title = {form.title}, thumbnail = {form.thumbnail}, description = {form.description}, price = {form.price}, rating = {form.rating}, tags = {form.tags}, updated_at = NOW() WHERE id = {id}").update().await?;
    }
    Ok(Redirect::to("/"))
}

pub async fn destroy(
    Authenticated(user): Authenticated<crate::models::User>,
    Params(id): Params<i64>,
) -> laravel::Result<Redirect> {
    if !can_manage(user.id, &user.role, id).await? {
        return Err(laravel::abort(403));
    }
    db::query!("DELETE FROM courses WHERE id = {id}").delete().await?;
    Ok(Redirect::to("/"))
}

async fn can_manage(user_id: u64, role: &str, course_id: i64) -> laravel::Result<bool> {
    if role == "admin" {
        return Ok(true);
    }
    if role != "teacher" {
        return Ok(false);
    }
    Ok(db::query!("SELECT c.id FROM courses c JOIN teachers t ON t.id = c.teacher_id WHERE t.user_id = {user_id} AND c.id = {course_id}").select_one().await?.is_some())
}
