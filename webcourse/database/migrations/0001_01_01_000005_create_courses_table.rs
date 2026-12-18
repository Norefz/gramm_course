use laravel::db::Transaction;

pub async fn migrate(tx: &mut Transaction<'_>) -> laravel::Result<()> {
    tx.schema().create("courses", |table| {
        table.id();
        table.foreign_id("teacher_id").nullable().references("teachers").null_on_delete();
        table.string("title");
        table.text("thumbnail");
        table.text("description");
        table.decimal("rating", 2, 1).default(0);
        table.decimal("price", 12, 0).default(0);
        table.text("tags").nullable();
        table.timestamps();
        table.index(["teacher_id"]);
    }).await
}
