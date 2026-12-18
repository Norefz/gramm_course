use laravel::auth::Auth;
use laravel::db;
use laravel::hash::Password;
use laravel::model::create;
use laravel::prelude::*;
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
    auth.attempt(&form.username, &form.password).await?;
    Ok(Redirect::to("/"))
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
