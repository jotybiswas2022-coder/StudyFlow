<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssignmentResource;
use App\Http\Resources\ExamResource;
use App\Http\Resources\StudyPlanResource;
use App\Services\NotificationService;
use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request, StatsService $stats, NotificationService $notifications)
    {
        $user = $request->user();
        $notifications->generate($user);

        $now = Carbon::now();
        $today = Carbon::today();

        // ---- Statistics cards ----
        $totalAssignments = $user->assignments()->count();
        $completedAssignments = $user->assignments()->where('status', 'completed')->count();
        $inProgressAssignments = $user->assignments()->where('status', 'in_progress')->count();
        $pendingAssignments = $totalAssignments - $completedAssignments;
        $overdueAssignments = $user->assignments()
            ->where('status', '!=', 'completed')
            ->where('due_date', '<', $now)
            ->count();

        $upcomingExamsCount = $user->exams()
            ->whereDate('exam_date', '>=', $today->toDateString())
            ->count();

        $totalMinutes = (int) $user->studySessions()->counted()->sum('duration_minutes');
        $thisWeekMinutes = $stats->minutesBetween($user, $today->copy()->subDays(6), $today);
        $streak = $stats->currentStreak($user);
        $todayMinutes = $stats->todayMinutes($user);
        $goalMinutes = max(1, (int) $user->daily_study_goal_minutes);

        // ---- Weekly activity (last 7 days) ----
        $weeklySeries = $stats->dailySeries($user, $today->copy()->subDays(6), $today);

        // ---- Assignment completion breakdown ----
        $statusCounts = $user->assignments()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $priorityCounts = $user->assignments()
            ->selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        // ---- Today's schedule ----
        $todaySchedule = $user->studyPlans()
            ->with('subject')
            ->whereDate('study_date', $today->toDateString())
            ->orderBy('start_time')
            ->get();

        // ---- Upcoming assignment deadlines & overdue ----
        $upcomingAssignments = $user->assignments()
            ->with('subject')
            ->where('status', '!=', 'completed')
            ->where('due_date', '>=', $now)
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        $overdueList = $user->assignments()
            ->with('subject')
            ->where('status', '!=', 'completed')
            ->where('due_date', '<', $now)
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        // ---- Upcoming exams ----
        $upcomingExams = $user->exams()
            ->with('subject')
            ->whereDate('exam_date', '>=', $today->toDateString())
            ->orderBy('exam_date')
            ->limit(5)
            ->get();

        return $this->ok([
            'stats' => [
                'total_assignments' => $totalAssignments,
                'completed_assignments' => $completedAssignments,
                'in_progress_assignments' => $inProgressAssignments,
                'pending_assignments' => $pendingAssignments,
                'overdue_assignments' => $overdueAssignments,
                'upcoming_exams' => $upcomingExamsCount,
                'total_study_minutes' => $totalMinutes,
                'week_study_minutes' => $thisWeekMinutes,
                'current_streak' => $streak,
                'today_study_minutes' => $todayMinutes,
                'daily_goal_minutes' => $goalMinutes,
                'goal_percent' => min(100, (int) round(($todayMinutes / $goalMinutes) * 100)),
                'completion_rate' => $totalAssignments > 0 ? (int) round(($completedAssignments / $totalAssignments) * 100) : 0,
            ],
            'today_schedule' => StudyPlanResource::collection($todaySchedule)->resolve(),
            'upcoming_assignments' => AssignmentResource::collection($upcomingAssignments)->resolve(),
            'overdue_assignments' => AssignmentResource::collection($overdueList)->resolve(),
            'upcoming_exams' => ExamResource::collection($upcomingExams)->resolve(),
            'weekly_activity' => $weeklySeries,
            'assignment_breakdown' => [
                'status' => [
                    'pending' => (int) ($statusCounts['pending'] ?? 0),
                    'in_progress' => (int) ($statusCounts['in_progress'] ?? 0),
                    'completed' => (int) ($statusCounts['completed'] ?? 0),
                ],
                'priority' => [
                    'low' => (int) ($priorityCounts['low'] ?? 0),
                    'medium' => (int) ($priorityCounts['medium'] ?? 0),
                    'high' => (int) ($priorityCounts['high'] ?? 0),
                ],
            ],
            'recent_activities' => $this->recentActivities($request),
        ]);
    }

    /**
     * Build a merged, time-sorted activity feed from real records.
     */
    private function recentActivities(Request $request): array
    {
        $user = $request->user();
        $activities = [];

        foreach ($user->assignments()->latest('updated_at')->limit(5)->get() as $a) {
            $activities[] = [
                'type' => 'assignment',
                'icon' => 'bi-journal-text',
                'color' => 'bg-soft-primary',
                'title' => 'Assignment: '.$a->title,
                'description' => 'Status is '.str_replace('_', ' ', $a->status).' · due '.$a->due_date?->format('M j, Y g:i A'),
                'created_at' => $a->updated_at?->toIso8601String(),
            ];
        }

        foreach ($user->studySessions()->counted()->latest('created_at')->limit(5)->get() as $s) {
            $activities[] = [
                'type' => 'session',
                'icon' => 'bi-stopwatch',
                'color' => 'bg-soft-success',
                'title' => 'Completed a '.$s->duration_minutes.' minute focus session',
                'description' => 'Session finished '.$s->ended_at?->format('M j, Y g:i A'),
                'created_at' => $s->created_at?->toIso8601String(),
            ];
        }

        foreach ($user->studyPlans()->latest('updated_at')->limit(4)->get() as $p) {
            $activities[] = [
                'type' => 'plan',
                'icon' => 'bi-calendar-check',
                'color' => 'bg-soft-info',
                'title' => ($p->is_completed ? 'Completed study plan: ' : 'Study plan: ').$p->title,
                'description' => 'Scheduled for '.$p->study_date?->format('M j, Y').' at '.Carbon::parse($p->start_time)->format('g:i A'),
                'created_at' => $p->updated_at?->toIso8601String(),
            ];
        }

        foreach ($user->notes()->latest('updated_at')->limit(4)->get() as $n) {
            $activities[] = [
                'type' => 'note',
                'icon' => 'bi-sticky',
                'color' => 'bg-soft-warning',
                'title' => 'Note: '.$n->title,
                'description' => 'Last edited '.$n->updated_at?->format('M j, Y g:i A'),
                'created_at' => $n->updated_at?->toIso8601String(),
            ];
        }

        foreach ($user->exams()->latest('updated_at')->limit(3)->get() as $e) {
            $activities[] = [
                'type' => 'exam',
                'icon' => 'bi-mortarboard',
                'color' => 'bg-soft-secondary',
                'title' => 'Exam: '.$e->title,
                'description' => 'Scheduled for '.$e->exam_date?->format('M j, Y'),
                'created_at' => $e->updated_at?->toIso8601String(),
            ];
        }

        usort($activities, fn ($a, $b) => strcmp((string) $b['created_at'], (string) $a['created_at']));

        return array_slice($activities, 0, 8);
    }
}
