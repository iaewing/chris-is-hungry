use laravel::model::{create, update};
use laravel::prelude::*;
use laravel::time::civil;
use laravel::view::View;

use crate::models::{
    HungryEntry, format_minutes, minutes_since_midnight, parse_date, parse_time,
};

#[laravel::input]
#[validate(anyone)]
pub struct StoreHungryEntry {
    pub right_now: Option<String>,
    pub date: Option<String>,
    pub time: Option<String>,
    #[validate(max_length(120))]
    pub note: Option<String>,
}

pub async fn index() -> laravel::Result<View> {
    let entries = HungryEntry::query()
        .filter(HungryEntry::deleted_at.is_null())
        .order_by(HungryEntry::time.asc())
        .order_by(HungryEntry::date.asc())
        .limit(5)
        .get()
        .await?;

    let recent_entries = HungryEntry::query()
        .filter(HungryEntry::deleted_at.is_null())
        .order_by(HungryEntry::created_at.desc())
        .order_by(HungryEntry::id.desc())
        .limit(5)
        .get()
        .await?;

    let all_times: Vec<civil::Time> = HungryEntry::query()
        .filter(HungryEntry::deleted_at.is_null())
        .pluck(HungryEntry::time)
        .await?;

    let total_count = all_times.len();
    let average_time = if total_count > 0 {
        let sum: u64 = all_times
            .iter()
            .map(|&t| u64::from(minutes_since_midnight(t)))
            .sum();
        let avg_minutes = (sum as f64 / total_count as f64).round() as u32;
        Some(format_minutes(avg_minutes))
    } else {
        None
    };

    let entry_views: Vec<_> = entries.iter().map(HungryEntry::to_view).collect();
    let recent_views: Vec<_> = recent_entries.iter().map(HungryEntry::to_view).collect();
    let earliest_pb = entry_views.first().map(|e| e.formatted_time.clone());

    let now = local_now();
    let now_time_label = now.format("%-I:%M %p");
    let today_date = now.format("%Y-%m-%d");
    let now_time_input = now.format("%H:%M");

    Ok(view(
        "welcome",
        data! {
            entries => entry_views,
            recent_entries => recent_views,
            total_count,
            average_time,
            earliest_pb,
            now_time_label,
            today_date,
            now_time_input,
        },
    ))
}

pub async fn store(Valid(input): Valid<StoreHungryEntry>) -> laravel::Result<Redirect> {
    let is_right_now = input
        .right_now
        .as_deref()
        .map(|v| matches!(v.trim().to_ascii_lowercase().as_str(), "1" | "true" | "on" | "yes"))
        .unwrap_or(false);

    let now = local_now();
    let now_date = now.date();
    let now_time = civil::time(now.hour(), now.minute(), 0, 0);

    let date = if is_right_now {
        now_date
    } else {
        input.date.as_deref().and_then(parse_date).unwrap_or(now_date)
    };

    let time = if is_right_now {
        now_time
    } else {
        input.time.as_deref().and_then(parse_time).unwrap_or(now_time)
    };

    let note = input
        .note
        .as_deref()
        .map(str::trim)
        .filter(|s| !s.is_empty())
        .map(ToOwned::to_owned);

    let entry = create!(HungryEntry {
        date,
        time,
        note,
        deleted_at: None,
    })
    .await?;

    let top_five_ids: Vec<i64> = HungryEntry::query()
        .filter(HungryEntry::deleted_at.is_null())
        .order_by(HungryEntry::time.asc())
        .order_by(HungryEntry::date.asc())
        .limit(5)
        .pluck(HungryEntry::id)
        .await?;

    let rank_index = top_five_ids.iter().position(|&id| id == entry.id);

    let formatted_time = entry.formatted_time();
    let status = match rank_index {
        Some(0) => format!("NEW #1 ALL-TIME RECORD ({formatted_time})! Chris is starving."),
        Some(idx) => format!(
            "Om nom nom! Landed #{} on the all-time leaderboard ({formatted_time}).",
            idx + 1
        ),
        None => format!("Om nom nom! Logged {formatted_time}."),
    };

    Ok(redirect!(index).with("status", status))
}

pub async fn destroy(Params(id): Params<i64>) -> laravel::Result<Redirect> {
    let mut entry = HungryEntry::query()
        .filter(HungryEntry::id.eq(id) & HungryEntry::deleted_at.is_null())
        .first_or_fail()
        .await?;

    update!(entry {
        deleted_at: Some(laravel::now().timestamp()),
    })
    .await?;

    Ok(redirect!(index).with("status", "False alarm — entry removed."))
}

fn local_now() -> laravel::time::ZonedDateTime {
    let tz = std::env::var("APP_TIMEZONE").unwrap_or_else(|_| "America/Toronto".to_owned());
    let utc = laravel::now();
    utc.in_tz(&tz).unwrap_or(utc)
}
