use app::http::handlers::hungry_entries;
use app::models::HungryEntry;
use laravel::model::create;
use laravel::testing::prelude::*;
use laravel::time::{Timestamp, civil};

#[laravel::test]
async fn the_empty_state_renders_when_there_are_no_entries(app: Application) {
    app.get("/")
        .await
        .assert_ok()
        .assert_see("Miraculously, Chris hasn't claimed to be hungry yet.");
}

#[laravel::test]
async fn storing_an_entry_normalizes_time_saves_optional_note_and_flashes_record_status(
    app: Application,
) -> laravel::Result<()> {
    app.post("/store")
        .form([
            ("date", "2026-01-23"),
            ("time", "9:05"),
            ("note", "Second breakfast"),
        ])
        .await
        .assert_redirect_to("/")
        .assert_session_has(
            "status",
            "NEW #1 ALL-TIME RECORD (9:05 AM)! Chris is starving.",
        );

    let entry = HungryEntry::query().first_or_fail().await?;
    assert_eq!(entry.date, civil::date(2026, 1, 23));
    assert_eq!(entry.time, civil::time(9, 5, 0, 0));
    assert_eq!(entry.note.as_deref(), Some("Second breakfast"));

    Ok(())
}

#[laravel::test]
async fn the_right_now_button_logs_the_current_date_and_time_ignoring_backdated_inputs(
    app: Application,
) -> laravel::Result<()> {
    let fixed: Timestamp = "2026-11-30T08:17:00Z".parse().unwrap();
    app.travel_to(fixed);

    app.post("/store")
        .form([
            ("right_now", "1"),
            ("date", "2025-05-01"),
            ("time", "15:30"),
            ("note", "Tacos"),
        ])
        .await
        .assert_redirect_to("/");

    let entry = HungryEntry::query().first_or_fail().await?;
    assert_eq!(entry.date, civil::date(2026, 11, 30));
    assert_eq!(entry.time, civil::time(8, 17, 0, 0));
    assert_eq!(entry.note.as_deref(), Some("Tacos"));

    Ok(())
}

#[laravel::test]
async fn the_leaderboard_displays_top_5_earliest_times_in_ascending_order_and_computes_stats(
    app: Application,
) -> laravel::Result<()> {
    for (date, time) in [
        (civil::date(2026, 1, 5), civil::time(11, 0, 0, 0)),
        (civil::date(2026, 1, 4), civil::time(8, 0, 0, 0)),
        (civil::date(2026, 1, 2), civil::time(9, 0, 0, 0)),
        (civil::date(2026, 1, 1), civil::time(9, 0, 0, 0)),
        (civil::date(2026, 1, 6), civil::time(10, 0, 0, 0)),
        (civil::date(2026, 1, 7), civil::time(12, 0, 0, 0)),
    ] {
        create!(HungryEntry {
            date,
            time,
            note: None,
            deleted_at: None,
        })
        .await?;
    }

    let response = app.get("/").await;
    response.assert_ok();
    response.assert_see_in_order(&[
        "8:00 AM",
        "Jan 4, 2026",
        "9:00 AM",
        "Jan 1, 2026",
        "9:00 AM",
        "Jan 2, 2026",
        "10:00 AM",
        "11:00 AM",
    ]);

    // Average of 08:00, 09:00, 09:00, 10:00, 11:00, 12:00 is 09:50 (9:50 AM)
    response.assert_see("9:50 AM");

    Ok(())
}

#[laravel::test]
async fn deleting_an_entry_soft_deletes_it_from_the_leaderboard(
    app: Application,
) -> laravel::Result<()> {
    let entry = create!(HungryEntry {
        date: civil::date(2026, 1, 23),
        time: civil::time(7, 45, 0, 0),
        note: Some("Accidental click".to_owned()),
        deleted_at: None,
    })
    .await?;

    app.delete(route!(hungry_entries::destroy, entry.id)?)
        .await
        .assert_redirect_to("/")
        .assert_session_has("status", "False alarm — entry removed.");

    let refreshed = HungryEntry::find_or_fail(entry.id).await?;
    assert!(refreshed.deleted_at.is_some());

    app.get("/")
        .await
        .assert_ok()
        .assert_see("Miraculously, Chris hasn't claimed to be hungry yet.");

    Ok(())
}
