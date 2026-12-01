use laravel::db::AnyTransaction;

pub async fn migrate(tx: &mut AnyTransaction<'_>) -> laravel::Result<()> {
    tx.schema()
        .create("hungry_entries", |table| {
            table.id();
            table.date("date");
            table.time("time");
            table.timestamps();
            table.timestamp("deleted_at").nullable();
        })
        .await
}
