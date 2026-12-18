use laravel::db::seeder;
use laravel::{db, model::create};

use crate::models::User;

#[seeder(default, without_events)]
pub async fn database() -> laravel::Result<()> {
    seed_demo_accounts().await?;

    let Ok(username) = std::env::var("ADMIN_USERNAME") else {
        return Ok(());
    };
    let Ok(password) = std::env::var("ADMIN_PASSWORD") else {
        return Ok(());
    };
    if username.trim().is_empty() || password.len() < 12 {
        return Ok(());
    }
    let existing = db::query!("SELECT id FROM users WHERE username = {username}")
        .select_one()
        .await?;
    if existing.is_none() {
        let email = format!("{username}@gramcourse.local");
        create!(User {
            name: &username,
            username: &username,
            email: &email,
            role: "admin",
            password: &password
        })
        .await?;
    }

    Ok(())
}

async fn seed_demo_accounts() -> laravel::Result<()> {
    if std::env::var("APP_ENV").as_deref() != Ok("local") {
        return Ok(());
    }

    let password = "CourseDemo123!".to_string();
    for (username, role) in [
        ("demo_student", "student"),
        ("demo_teacher", "teacher"),
        ("demo_admin", "admin"),
    ] {
        let username = username.to_string();
        let role = role.to_string();
        let user = db::query!("SELECT id FROM users WHERE username = {username}")
            .select_one()
            .await?;
        let user_id = match user {
            Some(user) => user.try_get::<u64>("id")?,
            None => {
                let email = format!("{username}@gramcourse.local");
                create!(User {
                    name: &username,
                    username: &username,
                    email: &email,
                    role: &role,
                    password: &password
                })
                .await?
                .id
            }
        };

        if role == "teacher" {
            let teacher = db::query!("SELECT id FROM teachers WHERE user_id = {user_id}")
                .select_one()
                .await?;
            if teacher.is_none() {
                db::query!("INSERT INTO teachers (user_id, bio, photo, expertise, created_at, updated_at) VALUES ({user_id}, '', NULL, '', NOW(), NOW())")
                    .insert()
                    .await?;
            }
        }
    }

    Ok(())
}
