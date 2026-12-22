<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class StatsService
{
    /**
     * Completed focus sessions only — incomplete sessions never count.
     */
    public function todayMinutes(User $user): int
    {
        return $this->minutesBetween($user, Carbon::today(), Carbon::today());
    }

    public function minutesBetween(User $user, Carbon $from, Carbon $to): int
    {
        return (int) $user->studySessions()
            ->counted()
            ->whereBetween('started_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->sum('duration_minutes');
    }

    /**
     * Consecutive days (ending today or yesterday) with at least one completed focus session.
     */
    public function currentStreak(User $user): int
    {
        $since = Carbon::today()->subDays(365);

        $days = $user->studySessions()
            ->counted()
            ->where('started_at', '>=', $since)
            ->pluck('started_at')
            ->map(fn ($dt) => Carbon::parse($dt)->toDateString())
            ->unique()
            ->flip();

        if ($days->isEmpty()) {
            return 0;
        }

        $cursor = Carbon::today();
        if (! $days->has($cursor->toDateString())) {
            $cursor->subDay();
            if (! $days->has($cursor->toDateString())) {
                return 0;
            }
        }

        $streak = 0;
        while ($days->has($cursor->toDateString())) {
            $streak++;
            $cursor->subDay();
        }

        return $streak;
    }

    /**
     * Per-day series between two dates (inclusive).
     *
     * @return array<int, array{date: string, label: string, short_label: string, minutes: int, sessions: int, assignments_completed: int}>
     */
    public function dailySeries(User $user, Carbon $from, Carbon $to): array
    {
        $start = $from->copy()->startOfDay();
        $end = $to->copy()->startOfDay();

        $minutes = $user->studySessions()
            ->counted()
            ->whereBetween('started_at', [$start, $to->copy()->endOfDay()])
            ->selectRaw('DATE(started_at) as day, SUM(duration_minutes) as total, COUNT(*) as sessions')
            ->groupBy('day')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->day)->toDateString());

        $completed = $user->assignments()
            ->whereNotNull('completed_at')
            ->whereBetween('completed_at', [$start, $to->copy()->endOfDay()])
            ->selectRaw('DATE(completed_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->day)->toDateString());

        $series = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $key = $cursor->toDateString();
            $series[] = [
                'date' => $key,
                'label' => $cursor->format('D, M j'),
                'short_label' => $cursor->format('D'),
                'minutes' => (int) ($minutes[$key]->total ?? 0),
                'sessions' => (int) ($minutes[$key]->sessions ?? 0),
                'assignments_completed' => (int) ($completed[$key]->total ?? 0),
            ];
            $cursor->addDay();
        }

        return $series;
    }
}
