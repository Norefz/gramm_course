use laravel::db::Transaction;

pub async fn migrate(tx: &mut Transaction<'_>) -> laravel::Result<()> {
    tx.schema().create("teachers", |table| {
        table.id();
        table.foreign_id("user_id").constrained().cascade_on_delete();
        table.text("bio");
        table.string("photo").nullable();
        table.string("expertise").nullable();
        table.timestamps();
        table.unique(["user_id"]);
    }).await
}
