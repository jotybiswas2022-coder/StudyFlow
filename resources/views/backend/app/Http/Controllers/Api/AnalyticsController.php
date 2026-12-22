<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request, StatsService $stats)
    {
        $user = $request->user();
        $today = Carbon::today();

        // ---- Resolve period range ----
        $period = $request->query('period', 'week');
        $from = null;
        $to = null;

        if ($request->filled('from') && $request->filled('to')) {
            try {
                $from = Carbon::parse($request->query('from'))->startOfDay();
                $to = Carbon::parse($request->query('to'))->startOfDay();
            } catch (\Throwable) {
                $from = $to = null;
            }
            if ($from && $to) {
                if ($to->lt($from)) {
                    [$from, $to] = [$to, $from];
                }
                if ($from->diffInDays($to) > 366) {
                    $from = $to->copy()->subDays(366);
                }
                $period = 'custom';
            }
        }

        if (! $from || ! $to) {
            $anchor = $today->copy();
            if ($request->filled('date')) {
                try {
                    $anchor = Carbon::parse($request->query('date'));
                } catch (\Throwable) {
                    $anchor = $today->copy();
                }
            }
            if ($period === 'month') {
                $from = $anchor->copy()->startOfMonth();
                $to = $anchor->copy()->endOfMonth();
            } else {
                $period = 'week';
                $to = $anchor->copy()->startOfDay();
                $from = $anchor->copy()->subDays(6)->startOfDay();
            }
        }

        $series = $stats->dailySeries($user, $from, $to);

        $periodMinutes = array_sum(array_column($series, 'minutes'));
        $sessionsCount = array_sum(array_column($series, 'sessions'));
        $daysStudied = count(array_filter($series, fn ($d) => $d['minutes'] > 0));
        $daysInPeriod = count($series);
        $consistency = $daysInPeriod > 0 ? (int) round(($daysStudied / $daysInPeriod) * 100) : 0;
        $bestDay = collect($series)->sortByDesc('minutes')->values()->first();

        // ---- Overall assignment stats ----
        $totalAssignments = $user->assignments()->count();
        $completedAssignments = $user->assignments()->where('status', 'completed')->count();
        $completionRate = $totalAssignments > 0 ? (int) round(($completedAssignments / $totalAssignments) * 100) : 0;

        $statusCounts = $user->assignments()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $priorityRows = $user->assignments()
            ->selectRaw("priority, COUNT(*) as total, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->groupBy('priority')
            ->get()
            ->keyBy('priority');

        // ---- Subject-wise study time within period ----
        $subjectRows = $user->studySessions()
            ->counted()
            ->whereBetween('started_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw('subject_id, SUM(duration_minutes) as minutes, COUNT(*) as sessions')
            ->groupBy('subject_id')
            ->orderByDesc('minutes')
            ->get();

        $subjectIds = $subjectRows->pluck('subject_id')->filter()->values();
        $subjects = $user->subjects()->whereIn('id', $subjectIds)->get()->keyBy('id');

        $subjectTime = $subjectRows->map(function ($row) use ($subjects, $periodMinutes) {
            $subject = $row->subject_id ? $subjects->get($row->subject_id) : null;

            return [
                'subject' => $subject ? [
                    'id' => $subject->id,
                    'name' => $subject->name,
                    'code' => $subject->code,
                    'color' => $subject->color,
                ] : null,
                'name' => $subject ? $subject->name : 'General',
                'color' => $subject ? $subject->color : '#94A3B8',
                'minutes' => (int) $row->minutes,
                'sessions' => (int) $row->sessions,
                'percentage' => $periodMinutes > 0 ? (int) round(((int) $row->minutes / $periodMinutes) * 100) : 0,
            ];
        })->values();

        return $this->ok([
            'period' => $period,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'summary' => [
                'today_minutes' => $stats->todayMinutes($user),
                'week_minutes' => $stats->minutesBetween($user, $today->copy()->subDays(6), $today),
                'month_minutes' => $stats->minutesBetween($user, $today->copy()->subDays(29), $today),
                'period_minutes' => $periodMinutes,
                'sessions_count' => $sessionsCount,
                'average_daily_minutes' => $daysInPeriod > 0 ? (int) round($periodMinutes / $daysInPeriod) : 0,
                'best_day' => $bestDay && $bestDay['minutes'] > 0 ? ['date' => $bestDay['date'], 'minutes' => $bestDay['minutes']] : null,
                'current_streak' => $stats->currentStreak($user),
                'days_studied' => $daysStudied,
                'days_in_period' => $daysInPeriod,
                'consistency_percent' => $consistency,
                'total_assignments' => $totalAssignments,
                'completed_assignments' => $completedAssignments,
                'completion_rate' => $completionRate,
                'daily_goal_minutes' => (int) $user->daily_study_goal_minutes,
            ],
            'trend' => $series,
            'subject_time' => $subjectTime,
            'assignment_status' => [
                'pending' => (int) ($statusCounts['pending'] ?? 0),
                'in_progress' => (int) ($statusCounts['in_progress'] ?? 0),
                'completed' => (int) ($statusCounts['completed'] ?? 0),
            ],
            'priority_breakdown' => [
                'low' => ['total' => (int) ($priorityRows['low']->total ?? 0), 'completed' => (int) ($priorityRows['low']->completed ?? 0)],
                'medium' => ['total' => (int) ($priorityRows['medium']->total ?? 0), 'completed' => (int) ($priorityRows['medium']->completed ?? 0)],
                'high' => ['total' => (int) ($priorityRows['high']->total ?? 0), 'completed' => (int) ($priorityRows['high']->completed ?? 0)],
            ],
        ]);
    }
}
