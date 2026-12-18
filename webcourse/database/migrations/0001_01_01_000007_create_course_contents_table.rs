use laravel::db::Transaction;

pub async fn migrate(tx: &mut Transaction<'_>) -> laravel::Result<()> {
    tx.schema().create("course_contents", |table| {
        table.id();
        table.foreign_id("course_id").constrained().cascade_on_delete();
        table.string("lesson_title");
        table.text("lesson_description");
        table.text("lesson_material");
        table.text("video_url").nullable();
        table.integer("order_no").default(1);
        table.timestamps();
        table.index(["course_id", "order_no"]);
    }).await
}
