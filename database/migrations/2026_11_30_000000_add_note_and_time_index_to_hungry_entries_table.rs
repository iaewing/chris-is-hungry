use laravel::db::AnyTransaction;

pub async fn migrate(tx: &mut AnyTransaction<'_>) -> laravel::Result<()> {
    tx.schema()
        .alter("hungry_entries", |table| {
            table.string("note").nullable();
            table.index(["time"]);
        })
        .await
}
