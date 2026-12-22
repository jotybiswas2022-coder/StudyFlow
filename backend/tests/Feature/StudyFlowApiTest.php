<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudyFlowApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Each HTTP call must resolve the user from its own token, like a real request.
     */
    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null)
    {
        $this->app['auth']->forgetGuards();

        return parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);
    }

    private function registerStudent(string $email = 'student@example.com', string $name = 'Test Student'): array
    {
        $res = $this->postJson('/api/register', [
            'name' => $name,
            'email' => $email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $res->assertStatus(201);

        return [$res->json('data.token'), $res->json('data.user')];
    }

    private function authHeaders(string $token): array
    {
        return ['Authorization' => 'Bearer '.$token, 'Accept' => 'application/json'];
    }

    public function test_register_login_logout_and_protected_routes(): void
    {
        [$token, $user] = $this->registerStudent();
        $this->assertNotEmpty($token);
        $this->assertSame('student@example.com', $user['email']);

        // Duplicate registration is rejected
        $this->postJson('/api/register', [
            'name' => 'Another',
            'email' => 'student@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(422);

        // Wrong credentials rejected
        $this->postJson('/api/login', ['email' => 'student@example.com', 'password' => 'wrongpass'])->assertStatus(422);

        // Login works
        $login = $this->postJson('/api/login', ['email' => 'student@example.com', 'password' => 'password123']);
        $login->assertOk()->assertJsonPath('success', true);

        // Protected routes require a token
        $this->getJson('/api/user')->assertStatus(401)->assertJsonPath('success', false);
        $this->getJson('/api/dashboard')->assertStatus(401);

        // Token grants access
        $this->getJson('/api/user', $this->authHeaders($token))->assertOk()->assertJsonPath('data.email', 'student@example.com');

        // Logout revokes the token
        $this->postJson('/api/logout', [], $this->authHeaders($token))->assertOk();
        $this->getJson('/api/user', $this->authHeaders($token))->assertStatus(401);

        // Validation errors use the consistent structure
        $this->postJson('/api/register', [])->assertStatus(422)->assertJsonPath('success', false)->assertJsonStructure(['message', 'errors']);
    }

    public function test_profile_settings_and_password_change(): void
    {
        [$token] = $this->registerStudent();
        $h = $this->authHeaders($token);

        $this->putJson('/api/profile', ['name' => 'New Name', 'email' => 'new@example.com'], $h)
            ->assertOk()->assertJsonPath('data.name', 'New Name')->assertJsonPath('data.email', 'new@example.com');

        $this->putJson('/api/settings', [
            'theme' => 'dark',
            'daily_study_goal_minutes' => 90,
            'notification_preferences' => ['daily_goals' => false],
        ], $h)->assertOk()
            ->assertJsonPath('data.theme', 'dark')
            ->assertJsonPath('data.daily_study_goal_minutes', 90)
            ->assertJsonPath('data.notification_preferences.daily_goals', false)
            ->assertJsonPath('data.notification_preferences.exam_reminders', true);

        $this->putJson('/api/settings', ['daily_study_goal_minutes' => 1], $h)->assertStatus(422);

        $this->putJson('/api/profile/password', [
            'current_password' => 'wrong',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ], $h)->assertStatus(422);

        $this->putJson('/api/profile/password', [
            'current_password' => 'password123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ], $h)->assertOk();

        $this->postJson('/api/login', ['email' => 'new@example.com', 'password' => 'newpassword123'])->assertOk();
    }

    public function test_password_reset_flow(): void
    {
        [$token] = $this->registerStudent();

        $this->postJson('/api/forgot-password', ['email' => 'student@example.com'])->assertOk();

        $row = DB::table('password_reset_tokens')->where('email', 'student@example.com')->first();
        $this->assertNotNull($row);

        $plain = 'brandnewpass1';
        // The database stores a hashed token; create a fresh one through the broker to test reset
        $resetToken = \Illuminate\Support\Facades\Password::broker()->createToken(User::where('email', 'student@example.com')->first());

        $this->postJson('/api/reset-password', [
            'token' => 'invalid-token',
            'email' => 'student@example.com',
            'password' => $plain,
            'password_confirmation' => $plain,
        ])->assertStatus(422);

        $this->postJson('/api/reset-password', [
            'token' => $resetToken,
            'email' => 'student@example.com',
            'password' => $plain,
            'password_confirmation' => $plain,
        ])->assertOk();

        // Old tokens are revoked and the new password works
        $this->getJson('/api/user', $this->authHeaders($token))->assertStatus(401);
        $this->postJson('/api/login', ['email' => 'student@example.com', 'password' => $plain])->assertOk();
    }

    public function test_subject_crud_and_delete_protection(): void
    {
        [$token] = $this->registerStudent();
        $h = $this->authHeaders($token);

        $create = $this->postJson('/api/subjects', ['name' => 'Mathematics', 'code' => 'MATH101', 'description' => 'Calculus', 'color' => '#6366F1'], $h);
        $create->assertStatus(201);
        $id = $create->json('data.id');

        // Duplicate code for the same student
        $this->postJson('/api/subjects', ['name' => 'Maths 2', 'code' => 'MATH101', 'color' => '#6366F1'], $h)->assertStatus(422);
        // Invalid color
        $this->postJson('/api/subjects', ['name' => 'Bad', 'code' => 'BAD1', 'color' => 'red'], $h)->assertStatus(422);

        $this->putJson("/api/subjects/{$id}", ['name' => 'Mathematics I', 'code' => 'MATH101', 'color' => '#8B5CF6'], $h)
            ->assertOk()->assertJsonPath('data.name', 'Mathematics I');

        // Referenced subject cannot be deleted
        $this->postJson('/api/notes', ['title' => 'Limits', 'subject_id' => $id, 'content' => 'Notes'], $h)->assertStatus(201);
        $this->deleteJson("/api/subjects/{$id}", [], $h)->assertStatus(422)->assertJsonPath('success', false);

        $noteId = $this->getJson('/api/notes', $h)->json('data.0.id');
        $this->deleteJson("/api/notes/{$noteId}", [], $h)->assertOk();
        $this->deleteJson("/api/subjects/{$id}", [], $h)->assertOk();

        $this->getJson('/api/subjects', $h)->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_study_plan_conflict_detection_and_toggle(): void
    {
        [$token] = $this->registerStudent();
        $h = $this->authHeaders($token);

        $first = $this->postJson('/api/study-plans', [
            'title' => 'Morning study',
            'study_date' => '2026-12-28',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ], $h)->assertStatus(201);
        $planId = $first->json('data.id');

        // Overlapping slot rejected
        $this->postJson('/api/study-plans', [
            'title' => 'Overlap',
            'study_date' => '2026-12-28',
            'start_time' => '10:30',
            'end_time' => '11:30',
        ], $h)->assertStatus(422)->assertJsonValidationErrors('start_time');

        // End before start rejected
        $this->postJson('/api/study-plans', [
            'title' => 'Bad range',
            'study_date' => '2026-12-28',
            'start_time' => '12:00',
            'end_time' => '11:00',
        ], $h)->assertStatus(422)->assertJsonValidationErrors('end_time');

        // Adjacent slot allowed
        $this->postJson('/api/study-plans', [
            'title' => 'Afternoon study',
            'study_date' => '2026-12-28',
            'start_time' => '11:00',
            'end_time' => '12:00',
        ], $h)->assertStatus(201);

        // Updating the same plan does not conflict with itself
        $this->putJson("/api/study-plans/{$planId}", [
            'title' => 'Morning study updated',
            'study_date' => '2026-12-28',
            'start_time' => '10:00',
            'end_time' => '11:00',
        ], $h)->assertOk()->assertJsonPath('data.title', 'Morning study updated');

        $this->patchJson("/api/study-plans/{$planId}/complete", [], $h)->assertOk()->assertJsonPath('data.is_completed', true);
        $this->getJson('/api/study-plans?view=completed', $h)->assertOk()->assertJsonCount(1, 'data');
        $this->deleteJson("/api/study-plans/{$planId}", [], $h)->assertOk();
    }

    public function test_assignment_crud_filters_and_status_updates(): void
    {
        [$token] = $this->registerStudent();
        $h = $this->authHeaders($token);

        $past = $this->postJson('/api/assignments', [
            'title' => 'Late essay',
            'due_date' => Carbon::now()->subDays(2)->toDateTimeString(),
            'priority' => 'high',
            'status' => 'pending',
        ], $h)->assertStatus(201);
        $pastId = $past->json('data.id');
        $this->assertTrue($past->json('data.is_overdue'));

        $future = $this->postJson('/api/assignments', [
            'title' => 'Future lab',
            'due_date' => Carbon::now()->addDays(4)->toDateTimeString(),
            'priority' => 'low',
            'status' => 'in_progress',
        ], $h)->assertStatus(201);
        $this->assertFalse($future->json('data.is_overdue'));

        $this->postJson('/api/assignments', ['title' => 'Missing fields'], $h)->assertStatus(422)->assertJsonValidationErrors(['due_date', 'priority']);

        // Filters, search, sort and pagination
        $this->getJson('/api/assignments?overdue=1', $h)->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.id', $pastId);
        $this->getJson('/api/assignments?priority=low', $h)->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/assignments?status=in_progress', $h)->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/assignments?search=Late', $h)->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/assignments?sort=title_asc', $h)->assertOk()->assertJsonPath('data.0.title', 'Future lab');
        $this->getJson('/api/assignments?per_page=1&page=2', $h)->assertOk()->assertJsonPath('meta.total', 2)->assertJsonPath('meta.current_page', 2)->assertJsonCount(1, 'data');

        // Status update sets and clears completed_at
        $done = $this->patchJson("/api/assignments/{$pastId}/status", ['status' => 'completed'], $h)->assertOk();
        $this->assertNotNull($done->json('data.completed_at'));
        $this->assertFalse($done->json('data.is_overdue'));
        $reopened = $this->patchJson("/api/assignments/{$pastId}/status", ['status' => 'pending'], $h)->assertOk();
        $this->assertNull($reopened->json('data.completed_at'));

        $this->deleteJson("/api/assignments/{$pastId}", [], $h)->assertOk();
    }

    public function test_exam_and_note_endpoints(): void
    {
        [$token] = $this->registerStudent();
        $h = $this->authHeaders($token);

        $exam = $this->postJson('/api/exams', [
            'title' => 'Calculus Midterm',
            'exam_date' => Carbon::today()->addDays(5)->toDateString(),
            'exam_time' => '09:00',
            'location' => 'Hall A',
        ], $h)->assertStatus(201)->assertJsonPath('data.days_remaining', 5);
        $examId = $exam->json('data.id');

        $this->postJson('/api/exams', ['title' => 'Past exam', 'exam_date' => Carbon::today()->subDays(3)->toDateString()], $h)->assertStatus(201);

        $this->getJson('/api/exams?scope=upcoming', $h)->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/exams?scope=past', $h)->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.is_upcoming', false);
        $this->putJson("/api/exams/{$examId}", ['title' => 'Calculus Final', 'exam_date' => Carbon::today()->addDays(9)->toDateString()], $h)
            ->assertOk()->assertJsonPath('data.title', 'Calculus Final')->assertJsonPath('data.days_remaining', 9);

        $note = $this->postJson('/api/notes', ['title' => 'Formula sheet', 'content' => '∫x dx = x²/2'], $h)->assertStatus(201);
        $noteId = $note->json('data.id');
        $this->patchJson("/api/notes/{$noteId}/pin", [], $h)->assertOk()->assertJsonPath('data.is_pinned', true);
        $this->getJson('/api/notes?pinned=1', $h)->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/notes?search=Formula', $h)->assertOk()->assertJsonCount(1, 'data');
        $this->deleteJson("/api/notes/{$noteId}", [], $h)->assertOk();
        $this->deleteJson("/api/exams/{$examId}", [], $h)->assertOk();
    }

    public function test_ownership_isolation_between_students(): void
    {
        [$tokenA] = $this->registerStudent('a@example.com', 'Student A');
        [$tokenB] = $this->registerStudent('b@example.com', 'Student B');
        $ha = $this->authHeaders($tokenA);
        $hb = $this->authHeaders($tokenB);

        $assignmentId = $this->postJson('/api/assignments', [
            'title' => 'Private task', 'due_date' => Carbon::now()->addDay()->toDateTimeString(), 'priority' => 'medium', 'status' => 'pending',
        ], $ha)->json('data.id');
        $subjectId = $this->postJson('/api/subjects', ['name' => 'Private', 'code' => 'PRV1', 'color' => '#6366F1'], $ha)->json('data.id');
        $examId = $this->postJson('/api/exams', ['title' => 'Private exam', 'exam_date' => Carbon::today()->addDays(2)->toDateString()], $ha)->json('data.id');
        $noteId = $this->postJson('/api/notes', ['title' => 'Private note', 'content' => 'secret'], $ha)->json('data.id');
        $planId = $this->postJson('/api/study-plans', ['title' => 'Private plan', 'study_date' => '2026-12-29', 'start_time' => '09:00', 'end_time' => '10:00'], $ha)->json('data.id');
        $sessionId = $this->postJson('/api/study-sessions', ['duration_minutes' => 25, 'started_at' => Carbon::now()->toDateTimeString(), 'completed' => true], $ha)->json('data.session.id');

        // Student B sees nothing
        $this->getJson('/api/subjects', $hb)->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/assignments', $hb)->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/exams', $hb)->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/notes', $hb)->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/study-plans', $hb)->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/study-sessions', $hb)->assertOk()->assertJsonCount(0, 'data');

        // Student B cannot read, update or delete Student A's records (404)
        $this->getJson("/api/assignments/{$assignmentId}", $hb)->assertStatus(404);
        $this->putJson("/api/assignments/{$assignmentId}", ['title' => 'Hacked', 'due_date' => Carbon::now()->addDay()->toDateTimeString(), 'priority' => 'low'], $hb)->assertStatus(404);
        $this->deleteJson("/api/assignments/{$assignmentId}", [], $hb)->assertStatus(404);
        $this->getJson("/api/subjects/{$subjectId}", $hb)->assertStatus(404);
        $this->putJson("/api/subjects/{$subjectId}", ['name' => 'Hacked', 'code' => 'HACK', 'color' => '#000000'], $hb)->assertStatus(404);
        $this->deleteJson("/api/subjects/{$subjectId}", [], $hb)->assertStatus(404);
        $this->getJson("/api/exams/{$examId}", $hb)->assertStatus(404);
        $this->deleteJson("/api/exams/{$examId}", [], $hb)->assertStatus(404);
        $this->getJson("/api/notes/{$noteId}", $hb)->assertStatus(404);
        $this->deleteJson("/api/notes/{$noteId}", [], $hb)->assertStatus(404);
        $this->getJson("/api/study-plans/{$planId}", $hb)->assertStatus(404);
        $this->patchJson("/api/study-plans/{$planId}/complete", [], $hb)->assertStatus(404);
        $this->deleteJson("/api/study-sessions/{$sessionId}", [], $hb)->assertStatus(404);

        // Student B cannot use Student A's subject when creating their own records
        $this->postJson('/api/assignments', ['title' => 'Sneaky', 'subject_id' => $subjectId, 'due_date' => Carbon::now()->addDay()->toDateTimeString(), 'priority' => 'low'], $hb)->assertStatus(422);

        // Student A still has everything intact
        $this->getJson("/api/assignments/{$assignmentId}", $ha)->assertOk()->assertJsonPath('data.title', 'Private task');
    }

    public function test_study_sessions_only_completed_focus_count_and_dashboard_and_analytics(): void
    {
        [$token, $user] = $this->registerStudent();
        $h = $this->authHeaders($token);

        $subjectId = $this->postJson('/api/subjects', ['name' => 'Physics', 'code' => 'PHY1', 'color' => '#10B981'], $h)->json('data.id');

        // Completed focus session: counts
        $this->postJson('/api/study-sessions', [
            'subject_id' => $subjectId, 'duration_minutes' => 25,
            'started_at' => Carbon::now()->subMinutes(30)->toDateTimeString(),
            'ended_at' => Carbon::now()->subMinutes(5)->toDateTimeString(),
            'session_type' => 'focus', 'completed' => true,
        ], $h)->assertStatus(201)->assertJsonPath('data.today_minutes', 25);

        // Incomplete focus session: must NOT count
        $this->postJson('/api/study-sessions', [
            'subject_id' => $subjectId, 'duration_minutes' => 50,
            'started_at' => Carbon::now()->subMinutes(10)->toDateTimeString(),
            'session_type' => 'focus', 'completed' => false,
        ], $h)->assertStatus(201)->assertJsonPath('data.today_minutes', 25);

        // Completed break: must NOT count as study time
        $this->postJson('/api/study-sessions', [
            'subject_id' => $subjectId, 'duration_minutes' => 5,
            'started_at' => Carbon::now()->toDateTimeString(),
            'session_type' => 'short_break', 'completed' => true,
        ], $h)->assertStatus(201)->assertJsonPath('data.today_minutes', 25);

        // Yesterday session for streak
        $this->postJson('/api/study-sessions', [
            'subject_id' => $subjectId, 'duration_minutes' => 40,
            'started_at' => Carbon::now()->subDay()->toDateTimeString(),
            'session_type' => 'focus', 'completed' => true,
        ], $h)->assertStatus(201)->assertJsonPath('data.current_streak', 2);

        // Assignments: 2 total, 1 completed
        $this->postJson('/api/assignments', ['title' => 'Done', 'due_date' => Carbon::now()->addDay()->toDateTimeString(), 'priority' => 'high', 'status' => 'completed'], $h)->assertStatus(201);
        $this->postJson('/api/assignments', ['title' => 'Pending', 'due_date' => Carbon::now()->addDays(2)->toDateTimeString(), 'priority' => 'low', 'status' => 'pending'], $h)->assertStatus(201);
        $this->postJson('/api/exams', ['title' => 'Final', 'exam_date' => Carbon::today()->addDays(4)->toDateString()], $h)->assertStatus(201);

        $this->getJson('/api/study-sessions', $h)->assertOk()
            ->assertJsonPath('summary.today_minutes', 25)
            ->assertJsonPath('summary.month_minutes', 65)
            ->assertJsonPath('summary.current_streak', 2)
            ->assertJsonPath('meta.total', 4);

        $dash = $this->getJson('/api/dashboard', $h)->assertOk();
        $dash->assertJsonPath('data.stats.total_assignments', 2)
            ->assertJsonPath('data.stats.completed_assignments', 1)
            ->assertJsonPath('data.stats.pending_assignments', 1)
            ->assertJsonPath('data.stats.upcoming_exams', 1)
            ->assertJsonPath('data.stats.total_study_minutes', 65)
            ->assertJsonPath('data.stats.current_streak', 2)
            ->assertJsonPath('data.stats.today_study_minutes', 25)
            ->assertJsonPath('data.stats.daily_goal_minutes', 60)
            ->assertJsonCount(7, 'data.weekly_activity')
            ->assertJsonCount(1, 'data.upcoming_exams');

        $analytics = $this->getJson('/api/analytics?period=week', $h)->assertOk();
        $analytics->assertJsonPath('data.summary.period_minutes', 65)
            ->assertJsonPath('data.summary.completion_rate', 50)
            ->assertJsonPath('data.summary.current_streak', 2)
            ->assertJsonPath('data.summary.days_studied', 2)
            ->assertJsonCount(7, 'data.trend')
            ->assertJsonCount(1, 'data.subject_time')
            ->assertJsonPath('data.subject_time.0.name', 'Physics')
            ->assertJsonPath('data.subject_time.0.minutes', 65);

        $month = $this->getJson('/api/analytics?period=month', $h)->assertOk();
        $this->assertGreaterThanOrEqual(28, count($month->json('data.trend')));

        $custom = $this->getJson('/api/analytics?from='.Carbon::today()->subDays(1)->toDateString().'&to='.Carbon::today()->toDateString(), $h)->assertOk();
        $custom->assertJsonPath('data.period', 'custom')->assertJsonPath('data.summary.period_minutes', 65)->assertJsonCount(2, 'data.trend');
    }

    public function test_notifications_are_generated_and_managed(): void
    {
        [$token] = $this->registerStudent();
        $h = $this->authHeaders($token);

        // Overdue assignment + upcoming exam + today's plan + reached daily goal
        $this->postJson('/api/assignments', ['title' => 'Overdue task', 'due_date' => Carbon::now()->subDay()->toDateTimeString(), 'priority' => 'high', 'status' => 'pending'], $h)->assertStatus(201);
        $this->postJson('/api/exams', ['title' => 'Near exam', 'exam_date' => Carbon::today()->addDays(2)->toDateString()], $h)->assertStatus(201);
        $this->postJson('/api/study-plans', ['title' => 'Today plan', 'study_date' => Carbon::today()->toDateString(), 'start_time' => '18:00', 'end_time' => '19:00'], $h)->assertStatus(201);
        $this->postJson('/api/study-sessions', ['duration_minutes' => 60, 'started_at' => Carbon::now()->toDateTimeString(), 'completed' => true], $h)->assertStatus(201);

        $list = $this->getJson('/api/notifications', $h)->assertOk();
        $this->assertSame(4, $list->json('meta.total'));
        $this->assertSame(4, $list->json('unread_count'));
        $types = collect($list->json('data'))->pluck('type')->sort()->values()->all();
        $this->assertSame(['assignment_overdue', 'daily_goal', 'exam', 'study_plan'], $types);

        // Calling again does not duplicate notifications
        $this->getJson('/api/notifications', $h)->assertOk()->assertJsonPath('meta.total', 4);

        $this->getJson('/api/notifications/unread-count', $h)->assertOk()->assertJsonPath('data.unread_count', 4);

        $firstId = $list->json('data.0.id');
        $this->postJson("/api/notifications/{$firstId}/read", [], $h)->assertOk()->assertJsonPath('data.unread_count', 3);
        $this->getJson('/api/notifications?filter=unread', $h)->assertOk()->assertJsonCount(3, 'data');

        $this->deleteJson("/api/notifications/{$firstId}", [], $h)->assertOk();
        $this->postJson('/api/notifications/read-all', [], $h)->assertOk()->assertJsonPath('data.unread_count', 0);
        $this->getJson('/api/notifications/unread-count', $h)->assertOk()->assertJsonPath('data.unread_count', 0);

        $this->deleteJson('/api/notifications/clear', [], $h)->assertOk();
        $this->getJson('/api/notifications', $h)->assertOk()->assertJsonPath('meta.total', 0);

        // Respects notification preferences (all disabled = no new notifications)
        $this->putJson('/api/settings', ['notification_preferences' => [
            'assignment_deadlines' => false, 'overdue_assignments' => false, 'exam_reminders' => false,
            'schedule_reminders' => false, 'daily_goals' => false,
        ]], $h)->assertOk();
        $this->getJson('/api/notifications', $h)->assertOk()->assertJsonPath('meta.total', 0);
    }
}
