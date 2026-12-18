use laravel::db::Transaction;

pub async fn migrate(tx: &mut Transaction<'_>) -> laravel::Result<()> {
    tx.schema().create("course_lessons", |table| {
        table.id();
        table.foreign_id("course_id").constrained().cascade_on_delete();
        table.text("long_description").nullable();
        table.text("what_you_learn").nullable();
        table.string("schedule_day").nullable();
        table.string("schedule_time").nullable();
        table.timestamps();
        table.unique(["course_id"]);
    }).await
}
