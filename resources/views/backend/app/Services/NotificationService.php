<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\StudyFlowNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function __construct(private readonly StatsService $stats) {}

    /**
     * Generate due notifications for a student (deduplicated by key).
     * Returns the number of new notifications created.
     */
    public function generate(User $user): int
    {
        return DB::transaction(function () use ($user) {
            $prefs = $user->notificationPrefs();
            $now = Carbon::now();

            $existingKeys = $user->notifications()
                ->get()
                ->map(fn ($n) => $n->data['key'] ?? null)
                ->filter()
                ->flip();

            // Keys the student deleted or cleared are not generated again
            $dismissedKeys = DB::table('dismissed_notifications')
                ->where('user_id', $user->id)
                ->pluck('notification_key');
            foreach ($dismissedKeys as $dismissedKey) {
                $existingKeys->put($dismissedKey, true);
            }

            $pending = [];
            $push = function (string $key, string $type, string $title, string $message) use (&$pending, $existingKeys) {
                if ($existingKeys->has($key) || isset($pending[$key])) {
                    return;
                }
                $pending[$key] = [$type, $title, $message];
            };

            // ---- Assignments: overdue + due soon ----
            if ($prefs['overdue_assignments'] || $prefs['assignment_deadlines']) {
                $assignments = $user->assignments()
                    ->where('status', '!=', 'completed')
                    ->where('due_date', '<=', $now->copy()->addDays(3))
                    ->orderBy('due_date')
                    ->get();

                foreach ($assignments as $a) {
                    $due = $a->due_date;
                    if ($a->isOverdue() && $prefs['overdue_assignments']) {
                        $push(
                            'assignment_overdue:'.$a->id.':'.$due->format('Y-m-d H:i'),
                            'assignment_overdue',
                            'Assignment overdue',
                            '"'.$a->title.'" was due '.$due->format('M j, Y g:i A').'. Complete it as soon as you can.'
                        );
                    } elseif (! $a->isOverdue() && $prefs['assignment_deadlines']) {
                        $diffHours = $now->diffInHours($due, false);
                        $when = $diffHours < 1
                            ? 'in less than an hour'
                            : ($diffHours < 24 ? 'in '.max(1, (int) round($diffHours)).' hour(s)' : 'in '.max(1, (int) round($diffHours / 24)).' day(s)');
                        $push(
                            'assignment_due:'.$a->id.':'.$due->format('Y-m-d H:i'),
                            'assignment',
                            'Assignment due soon',
                            '"'.$a->title.'" is due '.$when.' — '.$due->format('M j, Y g:i A').'.'
                        );
                    }
                }
            }

            // ---- Exams in the next 7 days ----
            if ($prefs['exam_reminders']) {
                $exams = $user->exams()
                    ->whereBetween('exam_date', [Carbon::today()->toDateString(), Carbon::today()->addDays(7)->toDateString()])
                    ->orderBy('exam_date')
                    ->get();

                foreach ($exams as $exam) {
                    if (! $exam->isUpcoming()) {
                        continue;
                    }
                    $days = $exam->daysRemaining();
                    $whenText = $days <= 0 ? 'today' : ($days === 1 ? 'tomorrow' : 'in '.$days.' days');
                    $timeText = $exam->exam_time ? ' at '.Carbon::createFromFormat('H:i:s', strlen($exam->exam_time) === 5 ? $exam->exam_time.':00' : $exam->exam_time)->format('g:i A') : '';
                    $push(
                        'exam:'.$exam->id.':'.$exam->exam_date->format('Y-m-d'),
                        'exam',
                        'Upcoming exam',
                        '"'.$exam->title.'" is '.$whenText.' ('.$exam->exam_date->format('M j, Y').$timeText.')'.($exam->location ? ' in '.$exam->location : '').'.'
                    );
                }
            }

            // ---- Today's study schedule ----
            if ($prefs['schedule_reminders']) {
                $plans = $user->studyPlans()
                    ->whereDate('study_date', Carbon::today()->toDateString())
                    ->where('is_completed', false)
                    ->orderBy('start_time')
                    ->get();

                foreach ($plans as $plan) {
                    $push(
                        'study_plan:'.$plan->id.':'.$plan->study_date->format('Y-m-d'),
                        'study_plan',
                        'Study session today',
                        '"'.$plan->title.'" starts at '.Carbon::parse($plan->start_time)->format('g:i A').'.'
                    );
                }
            }

            // ---- Daily study goal ----
            if ($prefs['daily_goals']) {
                $goal = (int) $user->daily_study_goal_minutes;
                $todayMinutes = $this->stats->todayMinutes($user);
                if ($goal > 0 && $todayMinutes >= $goal) {
                    $push(
                        'daily_goal:'.Carbon::today()->toDateString(),
                        'daily_goal',
                        'Daily study goal reached',
                        'Great job! You studied '.$todayMinutes.' minutes today and reached your daily goal of '.$goal.' minutes.'
                    );
                }
            }

            foreach ($pending as $key => [$type, $title, $message]) {
                $user->notify(new StudyFlowNotification($key, $type, $title, $message));
            }

            return count($pending);
        });
    }
}
