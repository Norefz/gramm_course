use app::models::User;
use laravel::db;
use laravel::model::create;
use laravel::testing::prelude::*;

#[laravel::test]
async fn teachers_cannot_read_or_change_another_teachers_course(app: Application) -> laravel::Result<()> {
    let owner = create!(User {
        name: "Course Owner",
        username: "course_owner",
        email: "course-owner@example.test",
        role: "teacher",
        password: "password",
    })
    .await?;
    let other = create!(User {
        name: "Other Teacher",
        username: "other_teacher",
        email: "other-teacher@example.test",
        role: "teacher",
        password: "password",
    })
    .await?;

    db::query!("INSERT INTO teachers (user_id, bio, photo, expertise, created_at, updated_at) VALUES ({owner.id}, '', NULL, '', NOW(), NOW())")
        .insert()
        .await?;
    db::query!("INSERT INTO teachers (user_id, bio, photo, expertise, created_at, updated_at) VALUES ({other.id}, '', NULL, '', NOW(), NOW())")
        .insert()
        .await?;
    let owner_profile = db::query!("SELECT id FROM teachers WHERE user_id = {owner.id}")
        .select_one()
        .await?
        .expect("owner profile exists");
    let owner_teacher_id = owner_profile.try_get::<i64>("id")?;
    db::query!("INSERT INTO courses (teacher_id, title, thumbnail, description, rating, price, tags, created_at, updated_at) VALUES ({owner_teacher_id}, 'Private Course', '/cover.png', 'Private course description', 4.5, 12000, '[\"rust\"]', NOW(), NOW())")
        .insert()
        .await?;
    let course = db::query!("SELECT id FROM courses WHERE teacher_id = {owner_teacher_id}")
        .select_one()
        .await?
        .expect("course exists");
    let course_id = course.try_get::<i64>("id")?;
    db::query!("INSERT INTO course_contents (course_id, lesson_title, lesson_description, lesson_material, video_url, order_no, created_at, updated_at) VALUES ({course_id}, 'Private lesson', 'Description', 'Owner only content', NULL, 1, NOW(), NOW())")
        .insert()
        .await?;
    let lesson = db::query!("SELECT id FROM course_contents WHERE course_id = {course_id}")
        .select_one()
        .await?
        .expect("lesson exists");
    let lesson_id = lesson.try_get::<i64>("id")?;

    let lessons_url = format!("/api/courses/{course_id}/lessons");
    app.get(&lessons_url).acting_as(&other).await.assert_forbidden();
    app.put(&format!("/api/courses/{course_id}"))
        .acting_as(&other)
        .form([
            ("title", "Changed course".to_string()),
            ("thumbnail", "/changed.png".to_string()),
            ("description", "Should not be stored".to_string()),
            ("price", "1".to_string()),
            ("rating", "1".to_string()),
        ])
        .await
        .assert_forbidden();
    app.post("/api/lessons")
        .acting_as(&other)
        .form([
            ("course_id", course_id.to_string()),
            ("title", "Unauthorized lesson".to_string()),
            ("description", "Should not be stored".to_string()),
            ("material", "Should not be stored".to_string()),
            ("order", "2".to_string()),
        ])
        .await
        .assert_forbidden();
    app.put(&format!("/api/lessons/{lesson_id}"))
        .acting_as(&other)
        .form([
            ("course_id", course_id.to_string()),
            ("title", "Changed lesson".to_string()),
            ("description", "Should not be stored".to_string()),
            ("material", "Should not be stored".to_string()),
            ("order", "1".to_string()),
        ])
        .await
        .assert_forbidden();
    app.put(&format!("/api/courses/{course_id}/schedule"))
        .acting_as(&other)
        .form([
            ("course_id", course_id.to_string()),
            ("day", "Senin".to_string()),
            ("time", "09:00–10:00".to_string()),
        ])
        .await
        .assert_forbidden();
    app.delete(&format!("/api/lessons/{lesson_id}"))
        .acting_as(&other)
        .await
        .assert_forbidden();
    app.delete(&format!("/api/courses/{course_id}"))
        .acting_as(&other)
        .await
        .assert_forbidden();

    app.get(&lessons_url).acting_as(&owner).await.assert_ok();
    app.assert_database_count("courses", 1).await;
    app.assert_database_count("course_contents", 1).await;

    Ok(())
}
