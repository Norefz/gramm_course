use laravel::auth::Auth;
use laravel::db;
use laravel::hash::Password;
use laravel::model::create;
use laravel::prelude::*;
use laravel::validation::invalid;
use serde_json::{Value, json};

use crate::models::User;

#[laravel::input]
#[validate(anyone)]
pub struct Register {
    #[validate(required, min_length(3), max_length(50), unique(User::username))]
    username: String,
    #[validate(required, password)]
    password: Password,
    #[validate(required)]
    role: String,
}

#[laravel::input]
#[validate(anyone)]
pub struct Login {
    #[validate(required)]
    username: String,
    #[validate(required)]
    password: Password,
}

fn is_public_demo_admin(username: &str) -> bool {
    username.trim().eq_ignore_ascii_case("demo_admin")
}

#[laravel::input]
#[validate(anyone)]
pub struct ApiRegister {
    #[validate(required)]
    username: String,
    #[validate(required)]
    password: Password,
    #[validate(required)]
    role: String,
}

pub async fn register(auth: Auth<User>, Valid(form): Valid<Register>) -> laravel::Result<Redirect> {
    if form.role != "student" && form.role != "teacher" {
        return Err(laravel::abort(422));
    }
    let email = format!("{}@gramcourse.local", form.username);
    let user = create!(User {
        name: &form.username,
        username: &form.username,
        email: &email,
        role: &form.role,
        password: &form.password,
    })
    .await?;
    if form.role == "teacher" {
        db::query!("INSERT INTO teachers (user_id, bio, photo, expertise, created_at, updated_at) VALUES ({user.id}, '', NULL, '', NOW(), NOW())").insert().await?;
    }
    auth.attempt(&form.username, &form.password).await?;
    Ok(Redirect::to("/"))
}

pub async fn login(auth: Auth<User>, Valid(form): Valid<Login>) -> laravel::Result<Redirect> {
    if is_public_demo_admin(&form.username) {
        invalid!(username => "These credentials do not match our records.");
    }

    auth.attempt(&form.username, &form.password).await?;
    Ok(Redirect::to("/"))
}

pub async fn api_login(auth: Auth<User>, Valid(form): Valid<Login>) -> laravel::Result<Json<Value>> {
    if is_public_demo_admin(&form.username) {
        return Ok(Json(
            json!({ "success": false, "message": "Invalid username or password." }),
        ));
    }

    if let Err(error) = auth.attempt(&form.username, &form.password).await {
        if error.status().as_u16() == 422 {
            return Ok(Json(
                json!({ "success": false, "message": "Invalid username or password." }),
            ));
        }
        return Err(error);
    }

    let user = auth.user().await?.ok_or_else(|| laravel::abort(500))?;
    let teacher_id = if user.role == "teacher" {
        let profile = db::query!("SELECT id FROM teachers WHERE user_id = {user.id}")
            .select_one()
            .await?;
        if let Some(profile) = profile {
            Some(profile.try_get::<i64>("id")?)
        } else {
            db::query!("INSERT INTO teachers (user_id, bio, photo, expertise, created_at, updated_at) VALUES ({user.id}, '', NULL, '', NOW(), NOW())").insert().await?;
            let profile = db::query!("SELECT id FROM teachers WHERE user_id = {user.id}")
                .select_one()
                .await?
                .or_abort(500)?;
            Some(profile.try_get::<i64>("id")?)
        }
    } else {
        None
    };
    let photo = user.photo.clone().unwrap_or_else(|| "/default-pfp.jpg".to_string());

    Ok(Json(json!({
        "success": true,
        "user": {
            "id": user.id,
            "username": user.username,
            "role": user.role,
            "teacher_id": teacher_id,
            "photo": photo,
        }
    })))
}

pub async fn api_register(Valid(form): Valid<ApiRegister>) -> laravel::Result<Json<Value>> {
    if form.role != "student" && form.role != "teacher" {
        return Ok(Json(json!({ "success": false, "message": "Registration failed!" })));
    }
    if form.username.trim().is_empty() {
        return Ok(Json(json!({ "success": false, "message": "All fields are required." })));
    }

    let username = form.username.trim().to_string();
    let exists = db::query!("SELECT id FROM users WHERE username = {username}")
        .select_one()
        .await?;
    if exists.is_some() {
        return Ok(Json(json!({ "success": false, "message": "Username already taken!" })));
    }

    let email = format!("{username}@gramcourse.local");
    let user = create!(User {
        name: &username,
        username: &username,
        email: &email,
        role: &form.role,
        password: &form.password,
    })
    .await?;
    if form.role == "teacher" {
        db::query!("INSERT INTO teachers (user_id, bio, photo, expertise, created_at, updated_at) VALUES ({user.id}, '', NULL, '', NOW(), NOW())").insert().await?;
    }

    Ok(Json(
        json!({ "success": true, "message": "Registration successful. Please login." }),
    ))
}

pub async fn logout(auth: Auth<User>) -> laravel::Result<Redirect> {
    auth.logout().await?;
    Ok(Redirect::to("/"))
}

pub async fn current_user(auth: Auth<User>) -> laravel::Result<Json<Value>> {
    let user = auth.user().await?;
    Ok(Json(
        json!({ "user": user.map(|user| json!({ "id": user.id, "username": user.username, "role": user.role, "photo": user.photo })) }),
    ))
}
