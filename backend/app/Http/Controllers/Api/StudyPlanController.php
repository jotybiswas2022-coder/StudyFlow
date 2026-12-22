<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyPlanRequest;
use App\Http\Resources\StudyPlanResource;
use App\Models\StudyPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class StudyPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->studyPlans()->with('subject')->orderBy('study_date')->orderBy('start_time');

        if ($date = $request->query('date')) {
            $query->whereDate('study_date', $date);
        }
        if ($from = $request->query('from')) {
            $query->whereDate('study_date', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->whereDate('study_date', '<=', $to);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }
        if ($request->filled('completed')) {
            $query->where('is_completed', $request->boolean('completed'));
        }
        if ($view = $request->query('view')) {
            $today = Carbon::today()->toDateString();
            if ($view === 'today') {
                $query->whereDate('study_date', $today);
            } elseif ($view === 'upcoming') {
                $query->whereDate('study_date', '>=', $today)->where('is_completed', false);
            } elseif ($view === 'completed') {
                $query->where('is_completed', true)->orderByDesc('completed_at');
            }
        }
        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($this->perPage($request, 100, 200));

        return $this->paginated($paginator, StudyPlanResource::class);
    }

    public function store(StudyPlanRequest $request)
    {
        $data = $request->validated();
        $data['start_time'] = substr($data['start_time'], 0, 5).':00';
        $data['end_time'] = substr($data['end_time'], 0, 5).':00';
        $data['is_completed'] = (bool) ($data['is_completed'] ?? false);
        $data['completed_at'] = $data['is_completed'] ? Carbon::now() : null;

        $plan = $request->user()->studyPlans()->create($data);

        return $this->created(new StudyPlanResource($plan->load('subject')), 'Study plan created successfully.');
    }

    public function show(Request $request, StudyPlan $studyPlan)
    {
        $this->owned($request, $studyPlan);

        return $this->ok(new StudyPlanResource($studyPlan->load('subject')));
    }

    public function update(StudyPlanRequest $request, StudyPlan $studyPlan)
    {
        $this->owned($request, $studyPlan);

        $data = $request->validated();

        if (isset($data['start_time'])) {
            $data['start_time'] = substr($data['start_time'], 0, 5).':00';
        }
        if (isset($data['end_time'])) {
            $data['end_time'] = substr($data['end_time'], 0, 5).':00';
        }

        if (array_key_exists('is_completed', $data)) {
            $data['is_completed'] = (bool) $data['is_completed'];
            $data['completed_at'] = $data['is_completed']
                ? ($studyPlan->completed_at ?? Carbon::now())
                : null;
        }

        $studyPlan->update($data);

        return $this->ok(new StudyPlanResource($studyPlan->fresh()->load('subject')), 'Study plan updated successfully.');
    }

    public function toggleComplete(Request $request, StudyPlan $studyPlan)
    {
        $this->owned($request, $studyPlan);

        $request->validate(['is_completed' => ['sometimes', 'boolean']]);

        $isCompleted = $request->has('is_completed')
            ? $request->boolean('is_completed')
            : ! $studyPlan->is_completed;

        $studyPlan->update([
            'is_completed' => $isCompleted,
            'completed_at' => $isCompleted ? Carbon::now() : null,
        ]);

        return $this->ok(
            new StudyPlanResource($studyPlan->fresh()->load('subject')),
            $isCompleted ? 'Study plan marked as completed.' : 'Study plan marked as not completed.'
        );
    }

    public function destroy(Request $request, StudyPlan $studyPlan)
    {
        $this->owned($request, $studyPlan);

        if (! $studyPlan->exists) {
            throw ValidationException::withMessages(['plan' => ['Study plan not found.']]);
        }

        $studyPlan->delete();

        return $this->ok(null, 'Study plan deleted.');
    }
}
