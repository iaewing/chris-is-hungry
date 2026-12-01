use laravel::model::model;
use laravel::time::{Dates, Timestamp, civil};
use serde::Serialize;

#[model]
pub struct HungryEntry {
    pub id: i64,
    pub date: civil::Date,
    pub time: civil::Time,
    pub note: Option<String>,
    pub created_at: Option<Timestamp>,
    pub updated_at: Option<Timestamp>,
    pub deleted_at: Option<Timestamp>,
}

#[derive(Clone, Debug, Serialize)]
pub struct HungryEntryView {
    pub id: i64,
    pub date: String,
    pub time: String,
    pub note: Option<String>,
    pub formatted_date: String,
    pub formatted_time: String,
}

impl HungryEntry {
    pub fn formatted_date(&self) -> String {
        self.date.format("%b %-d, %Y")
    }

    pub fn formatted_time(&self) -> String {
        format_hour_minute(self.time.hour() as u8, self.time.minute() as u8)
    }

    pub fn to_view(&self) -> HungryEntryView {
        HungryEntryView {
            id: self.id,
            date: self.date.format("%Y-%m-%d"),
            time: format!("{:02}:{:02}", self.time.hour(), self.time.minute()),
            note: self.note.clone(),
            formatted_date: self.formatted_date(),
            formatted_time: self.formatted_time(),
        }
    }
}

pub fn parse_date(raw: &str) -> Option<civil::Date> {
    let trimmed = raw.trim();
    if trimmed.is_empty() {
        return None;
    }

    trimmed.parse().ok()
}

pub fn parse_time(raw: &str) -> Option<civil::Time> {
    let trimmed = raw.trim();
    if trimmed.is_empty() {
        return None;
    }

    let mut parts = trimmed.split(':');
    let hour: i8 = parts.next()?.parse().ok()?;
    let minute: i8 = parts.next()?.parse().ok()?;
    if !(0..=23).contains(&hour) || !(0..=59).contains(&minute) {
        return None;
    }

    Some(civil::time(hour, minute, 0, 0))
}

pub fn minutes_since_midnight(time: civil::Time) -> u32 {
    u32::from(time.hour() as u8) * 60 + u32::from(time.minute() as u8)
}

pub fn format_minutes(total_minutes: u32) -> String {
    let hour = ((total_minutes / 60) % 24) as u8;
    let minute = (total_minutes % 60) as u8;
    format_hour_minute(hour, minute)
}

fn format_hour_minute(hour: u8, minute: u8) -> String {
    let period = if hour < 12 { "AM" } else { "PM" };
    let hour12 = match hour % 12 {
        0 => 12,
        h => h,
    };
    format!("{hour12}:{minute:02} {period}")
}
