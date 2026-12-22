<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudySessionRequest;
use App\Http\Resources\StudySessionResource;
use App\Models\StudySession;
use App\Services\StatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StudySessionController extends Controller
{
    public function __construct(private readonly StatsService $stats) {}

    public function index(Request $request)
    {
        $query = $request->user()->studySessions()->with('subject')->orderByDesc('started_at');

        if ($from = $request->query('from')) {
            $query->where('started_at', '>=', Carbon::parse($from)->startOfDay());
        }
        if ($to = $request->query('to')) {
            $query->where('started_at', '<=', Carbon::parse($to)->endOfDay());
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }
        if ($request->filled('session_type')) {
            $query->where('session_type', $request->query('session_type'));
        }

        $paginator = $query->paginate($this->perPage($request, 10, 100));

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => StudySessionResource::collection($paginator->items())->resolve(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'summary' => [
                'today_minutes' => $this->stats->todayMinutes($request->user()),
                'week_minutes' => $this->stats->minutesBetween($request->user(), Carbon::today()->subDays(6), Carbon::today()),
                'month_minutes' => $this->stats->minutesBetween($request->user(), Carbon::today()->subDays(29), Carbon::today()),
                'total_minutes' => (int) $request->user()->studySessions()->counted()->sum('duration_minutes'),
                'current_streak' => $this->stats->currentStreak($request->user()),
                'daily_goal_minutes' => (int) $request->user()->daily_study_goal_minutes,
            ],
        ]);
    }

    public function store(StudySessionRequest $request)
    {
        $data = $request->validated();

        $session = $request->user()->studySessions()->create([
            'subject_id' => $data['subject_id'] ?? null,
            'duration_minutes' => (int) $data['duration_minutes'],
            'started_at' => Carbon::parse($data['started_at']),
            'ended_at' => isset($data['ended_at']) ? Carbon::parse($data['ended_at']) : Carbon::now(),
            'session_type' => $data['session_type'] ?? 'focus',
            'completed' => (bool) ($data['completed'] ?? true),
        ]);

        return $this->created([
            'session' => new StudySessionResource($session->load('subject')),
            'today_minutes' => $this->stats->todayMinutes($request->user()),
            'current_streak' => $this->stats->currentStreak($request->user()),
            'daily_goal_minutes' => (int) $request->user()->daily_study_goal_minutes,
        ], $session->completed && $session->session_type === 'focus'
            ? 'Focus session saved. Great work!'
            : 'Session saved.');
    }

    public function show(Request $request, StudySession $studySession)
    {
        $this->owned($request, $studySession);

        return $this->ok(new StudySessionResource($studySession->load('subject')));
    }

    public function destroy(Request $request, StudySession $studySession)
    {
        $this->owned($request, $studySession);

        $studySession->delete();

        return $this->ok([
            'today_minutes' => $this->stats->todayMinutes($request->user()),
            'current_streak' => $this->stats->currentStreak($request->user()),
        ], 'Study session deleted.');
    }
}
