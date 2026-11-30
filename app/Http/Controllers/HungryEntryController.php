<?php

namespace App\Http\Controllers;

use App\Models\HungryEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HungryEntryController extends Controller
{
    public function index(): View
    {
        $entries = HungryEntry::orderBy('time', 'asc')
            ->orderBy('date', 'asc')
            ->limit(5)
            ->get();

        $recentEntries = HungryEntry::latest()
            ->limit(5)
            ->get();

        $allTimes = HungryEntry::pluck('time');
        $totalCount = $allTimes->count();
        $averageTime = null;

        if ($totalCount > 0) {
            $avgMinutes = (int) round($allTimes->avg(function (string $time) {
                $parsed = Carbon::parse($time);

                return ($parsed->hour * 60) + $parsed->minute;
            }));

            $averageTime = Carbon::createFromTime(intdiv($avgMinutes, 60), $avgMinutes % 60)->format('g:i A');
        }

        return view('welcome', [
            'entries' => $entries,
            'recentEntries' => $recentEntries,
            'totalCount' => $totalCount,
            'averageTime' => $averageTime,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $isRightNow = $request->boolean('right_now');

        $rawDate = $isRightNow ? null : $request->input('date');
        $rawTime = $isRightNow ? null : $request->input('time');

        $date = filled($rawDate) ? Carbon::parse($rawDate)->toDateString() : now()->toDateString();
        $time = filled($rawTime) ? Carbon::parse($rawTime)->format('H:i') : now()->format('H:i');
        $note = filled($request->input('note')) ? trim((string) $request->input('note')) : null;

        $entry = HungryEntry::create([
            'date' => $date,
            'time' => $time,
            'note' => $note,
        ]);

        $topFiveIds = HungryEntry::orderBy('time', 'asc')
            ->orderBy('date', 'asc')
            ->limit(5)
            ->pluck('id');

        $rankIndex = $topFiveIds->search($entry->id);

        $status = match (true) {
            $rankIndex === 0 => "NEW #1 ALL-TIME RECORD ({$entry->formatted_time})! Chris is starving.",
            $rankIndex !== false => 'Om nom nom! Landed #' . ($rankIndex + 1) . " on the all-time leaderboard ({$entry->formatted_time}).",
            default => "Om nom nom! Logged {$entry->formatted_time}.",
        };

        return redirect()->route('dashboard')->with('status', $status);
    }

    public function destroy(HungryEntry $hungryEntry): RedirectResponse
    {
        $hungryEntry->delete();

        return redirect()->route('dashboard')->with('status', 'False alarm — entry removed.');
    }
}
