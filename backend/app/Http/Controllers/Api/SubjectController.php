<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectRequest;
use App\Http\Resources\AssignmentResource;
use App\Http\Resources\NoteResource;
use App\Http\Resources\StudyPlanResource;
use App\Http\Resources\SubjectResource;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->subjects()
            ->withCount(['assignments', 'studyPlans', 'exams', 'notes'])
            ->orderBy('name');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%");
            });
        }

        return $this->ok(SubjectResource::collection($query->get())->resolve());
    }

    public function store(SubjectRequest $request)
    {
        $subject = $request->user()->subjects()->create($request->validated());

        return $this->created(new SubjectResource($subject), 'Subject created successfully.');
    }

    public function show(Request $request, Subject $subject)
    {
        $this->owned($request, $subject);

        $subject->loadCount(['assignments', 'studyPlans', 'exams', 'notes']);

        $assignments = $subject->assignments()->with('subject')->orderBy('due_date')->limit(50)->get();
        $plans = $subject->studyPlans()->with('subject')->orderByDesc('study_date')->limit(50)->get();
        $notes = $subject->notes()->with('subject')->orderByDesc('updated_at')->limit(50)->get();

        return $this->ok([
            'subject' => new SubjectResource($subject),
            'assignments' => AssignmentResource::collection($assignments)->resolve(),
            'study_plans' => StudyPlanResource::collection($plans)->resolve(),
            'notes' => NoteResource::collection($notes)->resolve(),
        ]);
    }

    public function update(SubjectRequest $request, Subject $subject)
    {
        $this->owned($request, $subject);
        $subject->update($request->validated());

        return $this->ok(new SubjectResource($subject->loadCount(['assignments', 'studyPlans', 'exams', 'notes'])), 'Subject updated successfully.');
    }

    public function destroy(Request $request, Subject $subject)
    {
        $this->owned($request, $subject);

        $counts = [
            'assignments' => $subject->assignments()->count(),
            'study plans' => $subject->studyPlans()->count(),
            'exams' => $subject->exams()->count(),
            'notes' => $subject->notes()->count(),
            'study sessions' => $subject->studySessions()->count(),
        ];

        $used = array_filter($counts);
        if ($used) {
            $parts = [];
            foreach ($used as $label => $count) {
                $parts[] = $count.' '.$label;
            }

            return $this->fail(
                'Cannot delete "'.$subject->name.'" because it is still used by '.implode(', ', $parts).'. Reassign or delete those records first.',
                422
            );
        }

        $name = $subject->name;
        $subject->delete();

        return $this->ok(null, 'Subject "'.$name.'" deleted.');
    }
}
