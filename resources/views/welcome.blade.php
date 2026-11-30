<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">

    <title>{{ config('app.name', 'Chris is Hungry') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] flex p-4 sm:p-6 lg:p-10 items-center lg:justify-center min-h-screen flex-col">
    <div class="w-full max-w-4xl flex flex-col gap-4">
        @if (session('status'))
            <div role="status"
                class="w-full rounded-lg border border-amber-500/40 bg-amber-50 dark:bg-amber-950/40 text-amber-950 dark:text-amber-200 px-4 py-3 text-sm font-medium">
                🍔 {{ session('status') }}
            </div>
        @endif

        <main
            class="flex w-full flex-col lg:flex-row rounded-xl overflow-hidden shadow-[0px_1px_3px_rgba(0,0,0,0.06),inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] bg-white dark:bg-[#161615]">
            <section
                class="flex-1 p-6 sm:p-8 lg:p-10 flex flex-col justify-between gap-8 border-b lg:border-b-0 lg:border-r border-[#1914001f] dark:border-[#fffaed1f]">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-900 dark:text-amber-300 px-3 py-1 text-xs font-semibold tracking-wide uppercase mb-3">
                        <span>🍽️ Live Hunger Tracker</span>
                    </div>
                    <h1 id="log-heading" class="text-2xl sm:text-3xl font-semibold tracking-tight mb-1">Chris is Hungry</h1>
                    <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mb-6">
                        Document the exact moment the stomach rumble begins.
                    </p>

                    <form action="{{ route('store') }}" method="POST" aria-labelledby="log-heading" class="flex flex-col gap-4">
                        @csrf

                        <button type="submit" name="right_now" value="1"
                            class="w-full min-h-12 cursor-pointer rounded-lg bg-amber-500 hover:bg-amber-600 dark:bg-amber-400 dark:hover:bg-amber-300 text-[#1b1b18] font-semibold text-base px-5 py-3 shadow-xs transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                            🚨 He's Hungry Right Now ({{ now()->format('g:i A') }})
                        </button>

                        <div class="relative flex items-center py-1">
                            <div class="grow border-t border-[#1914001a] dark:border-[#fffaed1a]"></div>
                            <span class="shrink mx-3 text-xs uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">or backdate a sighting</span>
                            <div class="grow border-t border-[#1914001a] dark:border-[#fffaed1a]"></div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1">
                                <label for="date" class="text-sm font-medium">Date</label>
                                <input type="date" name="date" id="date"
                                    value="{{ old('date', now()->toDateString()) }}"
                                    class="min-h-12 rounded-md border border-[#767676] dark:border-[#62605b] bg-transparent px-3 py-2 text-[max(1rem,1em)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label for="time" class="text-sm font-medium">Time</label>
                                <input type="time" name="time" id="time"
                                    value="{{ old('time', now()->format('H:i')) }}"
                                    class="min-h-12 rounded-md border border-[#767676] dark:border-[#62605b] bg-transparent px-3 py-2 text-[max(1rem,1em)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500" />
                            </div>
                        </div>

                        <div class="flex flex-col gap-1">
                            <label for="note" class="text-sm font-medium">
                                Craving / Context <span class="font-normal text-[#706f6c] dark:text-[#A1A09A]">(optional)</span>
                            </label>
                            <input type="text" name="note" id="note" maxlength="120"
                                value="{{ old('note') }}"
                                placeholder="e.g. Second breakfast, tacos, staring at fridge..."
                                class="min-h-12 rounded-md border border-[#767676] dark:border-[#62605b] bg-transparent px-3 py-2 text-[max(1rem,1em)] placeholder:text-[#706f6c] dark:placeholder:text-[#8a8983] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500" />
                        </div>

                        <button type="submit"
                            class="min-h-12 cursor-pointer inline-flex items-center justify-center dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white hover:bg-black hover:border-black px-5 py-2.5 bg-[#1b1b18] rounded-lg border border-black text-white text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
                            Om nom nom
                        </button>
                    </form>
                </div>

                <dl class="grid grid-cols-3 gap-3 pt-6 border-t border-[#1914001a] dark:border-[#fffaed1a] text-center">
                    <div class="rounded-lg bg-[#f7f7f5] dark:bg-[#1f1f1d] p-3">
                        <dt class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Sightings</dt>
                        <dd class="text-lg font-semibold mt-0.5">{{ $totalCount }}</dd>
                    </div>
                    <div class="rounded-lg bg-[#f7f7f5] dark:bg-[#1f1f1d] p-3">
                        <dt class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Avg Time</dt>
                        <dd class="text-lg font-semibold mt-0.5">{{ $averageTime ?? '—' }}</dd>
                    </div>
                    <div class="rounded-lg bg-[#f7f7f5] dark:bg-[#1f1f1d] p-3">
                        <dt class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Earliest PB</dt>
                        <dd class="text-lg font-semibold mt-0.5">{{ $entries->first()?->formatted_time ?? '—' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="flex-1 p-6 sm:p-8 lg:p-10 flex flex-col gap-8 bg-[#fafaf8] dark:bg-[#121211]">
                <div>
                    <div class="flex items-baseline justify-between gap-2 mb-4">
                        <h2 id="leaderboard-heading" class="text-xl sm:text-2xl font-semibold tracking-tight">🏆 Top 5 of All Time</h2>
                        <span class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Earliest in the day</span>
                    </div>

                    <div tabindex="0" role="region" aria-labelledby="leaderboard-heading" class="overflow-x-auto">
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="border-b border-[#1914001f] dark:border-[#fffaed1f] text-[#706f6c] dark:text-[#A1A09A]">
                                    <th scope="col" class="font-medium pb-2.5 pr-3">Rank</th>
                                    <th scope="col" class="font-medium pb-2.5 pr-3">Time</th>
                                    <th scope="col" class="font-medium pb-2.5 pr-3">Date</th>
                                    <th scope="col" class="font-medium pb-2.5">Craving</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#19140012] dark:divide-[#fffaed12]">
                                @forelse($entries as $index => $entry)
                                    <tr>
                                        <th scope="row" class="py-2.5 pr-3 font-medium whitespace-nowrap">
                                            @if ($index === 0)
                                                🥇 #1
                                            @elseif ($index === 1)
                                                🥈 #2
                                            @elseif ($index === 2)
                                                🥉 #3
                                            @else
                                                #{{ $index + 1 }}
                                            @endif
                                        </th>
                                        <td class="py-2.5 pr-3 font-semibold whitespace-nowrap">{{ $entry->formatted_time }}</td>
                                        <td class="py-2.5 pr-3 text-[#706f6c] dark:text-[#A1A09A] whitespace-nowrap">{{ $entry->formatted_date }}</td>
                                        <td class="py-2.5 text-[#706f6c] dark:text-[#A1A09A] wrap-break-word">
                                            {{ $entry->note ?? '—' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-[#706f6c] dark:text-[#A1A09A]">
                                            Miraculously, Chris hasn't claimed to be hungry yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($recentEntries->isNotEmpty())
                    <div class="pt-6 border-t border-[#1914001a] dark:border-[#fffaed1a]">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-3">
                            Recent Sightings
                        </h3>
                        <ul class="divide-y divide-[#19140012] dark:divide-[#fffaed12] text-sm">
                            @foreach ($recentEntries as $recent)
                                <li class="py-2 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <span class="font-medium">{{ $recent->formatted_time }}</span>
                                        <span class="text-[#706f6c] dark:text-[#A1A09A]">· {{ $recent->formatted_date }}</span>
                                        @if ($recent->note)
                                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] wrap-break-word">{{ $recent->note }}</p>
                                        @endif
                                    </div>
                                    <form action="{{ route('entries.destroy', $recent) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="cursor-pointer min-h-12 -my-2 px-3 inline-flex items-center rounded text-xs font-medium text-[#706f6c] hover:text-red-600 dark:text-[#A1A09A] dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500">
                                            Undo<span class="sr-only"> {{ $recent->formatted_time }} on {{ $recent->formatted_date }}</span>
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        </main>
    </div>
</body>

</html>
