use laravel::db::Transaction;

pub async fn migrate(tx: &mut Transaction<'_>) -> laravel::Result<()> {
    tx.schema().alter("users", |table| {
        table.string("username").nullable().unique();
        table.string("role").default("student");
        table.string("photo").nullable();
    }).await?;

    tx.query("UPDATE users SET username = name WHERE username IS NULL OR username = ''")
        .update()
        .await?;

    Ok(())
}
