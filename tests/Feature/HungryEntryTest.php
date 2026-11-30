<?php

use App\Models\HungryEntry;
use Illuminate\Support\Carbon;

test('the empty state renders when there are no entries', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee("Miraculously, Chris hasn't claimed to be hungry yet.", escape: false);
});

test('storing an entry normalizes time, saves optional note, and flashes record status', function () {
    $this->post('/store', [
        'date' => '2026-01-23',
        'time' => '9:05',
        'note' => 'Second breakfast',
    ])
        ->assertRedirect('/')
        ->assertSessionHas('status', 'NEW #1 ALL-TIME RECORD (9:05 AM)! Chris is starving.');

    $entry = HungryEntry::firstOrFail();
    expect($entry->date)->toBe('2026-01-23')
        ->and($entry->time)->toBe('09:05')
        ->and($entry->note)->toBe('Second breakfast');
});

test('the right now button logs the current date and time ignoring backdated inputs', function () {
    Carbon::setTestNow(Carbon::parse('2026-11-30 08:17:00', config('app.timezone')));

    $this->post('/store', [
        'right_now' => '1',
        'date' => '2025-05-01',
        'time' => '15:30',
        'note' => 'Tacos',
    ])->assertRedirect('/');

    $entry = HungryEntry::firstOrFail();
    expect($entry->date)->toBe('2026-11-30')
        ->and($entry->time)->toBe('08:17')
        ->and($entry->note)->toBe('Tacos');
});

test('the leaderboard displays top 5 earliest times in ascending order and computes stats', function () {
    HungryEntry::factory()->create(['date' => '2026-01-05', 'time' => '11:00']);
    HungryEntry::factory()->create(['date' => '2026-01-04', 'time' => '08:00']);
    HungryEntry::factory()->create(['date' => '2026-01-02', 'time' => '09:00']);
    HungryEntry::factory()->create(['date' => '2026-01-01', 'time' => '09:00']);
    HungryEntry::factory()->create(['date' => '2026-01-06', 'time' => '10:00']);
    HungryEntry::factory()->create(['date' => '2026-01-07', 'time' => '12:00']);

    $response = $this->get('/')->assertOk();

    $response->assertSeeInOrder([
        '8:00 AM',
        'Jan 4, 2026',
        '9:00 AM',
        'Jan 1, 2026',
        '9:00 AM',
        'Jan 2, 2026',
        '10:00 AM',
        '11:00 AM',
    ]);

    // Average of 08:00, 09:00, 09:00, 10:00, 11:00, 12:00 is 09:50 (9:50 AM)
    $response->assertSee('9:50 AM');
});

test('deleting an entry soft-deletes it from the leaderboard', function () {
    $entry = HungryEntry::factory()->create([
        'date' => '2026-01-23',
        'time' => '07:45',
        'note' => 'Accidental click',
    ]);

    $this->delete(route('entries.destroy', $entry))
        ->assertRedirect('/')
        ->assertSessionHas('status', 'False alarm — entry removed.');

    $this->assertSoftDeleted('hungry_entries', ['id' => $entry->id]);
});
