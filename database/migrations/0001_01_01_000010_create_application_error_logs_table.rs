use laravel::db::Transaction;

pub async fn migrate(tx: &mut Transaction<'_>) -> laravel::Result<()> {
    tx.schema()
        .create("application_error_logs", |table| {
            table.id();
            table.integer("status");
            table.string("method");
            table.text("path");
            table.string("request_id").nullable();
            table.timestamp("created_at").use_current();
            table.index(["created_at"]);
        })
        .await
}
