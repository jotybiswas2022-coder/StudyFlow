<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExamRequest;
use App\Http\Resources\ExamResource;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->exams()->with('subject');

        $scope = $request->query('scope', 'all');
        $today = Carbon::today();

        if ($scope === 'upcoming') {
            $query->whereDate('exam_date', '>=', $today->toDateString());
            $query->orderBy('exam_date')->orderByRaw('exam_time IS NULL')->orderBy('exam_time');
        } elseif ($scope === 'past') {
            $query->whereDate('exam_date', '<', $today->toDateString());
            $query->orderByDesc('exam_date');
        } else {
            $query->orderBy('exam_date')->orderByRaw('exam_time IS NULL')->orderBy('exam_time');
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }
        if ($month = $request->query('month')) {
            // month format: YYYY-MM
            if (preg_match('/^\d{4}-\d{2}$/', $month)) {
                $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
                $query->whereBetween('exam_date', [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()]);
            }
        }
        if ($from = $request->query('from')) {
            $query->whereDate('exam_date', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->whereDate('exam_date', '<=', $to);
        }
        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $paginator = $query->paginate($this->perPage($request, 12, 100));

        return $this->paginated($paginator, ExamResource::class);
    }

    public function store(ExamRequest $request)
    {
        $data = $request->validated();
        if (! empty($data['exam_time'])) {
            $data['exam_time'] = substr($data['exam_time'], 0, 5).':00';
        }

        $exam = $request->user()->exams()->create($data + ['subject_id' => null]);

        return $this->created(new ExamResource($exam->load('subject')), 'Exam added successfully.');
    }

    public function show(Request $request, Exam $exam)
    {
        $this->owned($request, $exam);

        return $this->ok(new ExamResource($exam->load('subject')));
    }

    public function update(ExamRequest $request, Exam $exam)
    {
        $this->owned($request, $exam);

        $data = $request->validated();
        if (array_key_exists('exam_time', $data) && $data['exam_time']) {
            $data['exam_time'] = substr($data['exam_time'], 0, 5).':00';
        }

        $exam->update($data);

        return $this->ok(new ExamResource($exam->fresh()->load('subject')), 'Exam updated successfully.');
    }

    public function destroy(Request $request, Exam $exam)
    {
        $this->owned($request, $exam);

        $title = $exam->title;
        $exam->delete();

        return $this->ok(null, 'Exam "'.$title.'" deleted.');
    }
}
