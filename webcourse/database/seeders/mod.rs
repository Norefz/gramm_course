use laravel::db::seeder;
use laravel::{db, model::create};

use crate::models::User;

#[seeder(default, without_events)]
pub async fn database() -> laravel::Result<()> {
    let Ok(username) = std::env::var("ADMIN_USERNAME") else { return Ok(()); };
    let Ok(password) = std::env::var("ADMIN_PASSWORD") else { return Ok(()); };
    if username.trim().is_empty() || password.len() < 12 { return Ok(()); }
    let existing = db::query!("SELECT id FROM users WHERE username = {username}").select_one().await?;
    if existing.is_none() {
        create!(User { username: &username, role: "admin", password: &password }).await?;
    }

    Ok(())
}
