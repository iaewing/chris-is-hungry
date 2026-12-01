use laravel::prelude::*;

use crate::http::handlers::hungry_entries;

pub fn routes(route: &mut Router) {
    route.get("/", hungry_entries::index);
    route.post("/store", hungry_entries::store);
    route.delete("/entries/{hungry_entry}", hungry_entries::destroy);

    route.fallback(async || laravel::abort(404));
}
