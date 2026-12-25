use laravel::db::Transaction;

pub async fn migrate(tx: &mut Transaction<'_>) -> laravel::Result<()> {
    tx.schema()
        .alter("course_lessons", |table| {
            table.drop_column(["schedule_day", "schedule_time"]);
        })
        .await
}
