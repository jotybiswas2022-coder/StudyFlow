<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignmentRequest;
use App\Http\Requests\AssignmentStatusRequest;
use App\Http\Resources\AssignmentResource;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->assignments()->with('subject');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%");
            });
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->query('priority'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }
        if ($request->boolean('overdue')) {
            $query->where('status', '!=', 'completed')->where('due_date', '<', Carbon::now());
        }

        $sort = $request->query('sort', 'due_date_asc');
        match ($sort) {
            'due_date_desc' => $query->orderByDesc('due_date'),
            'created_at_desc' => $query->orderByDesc('created_at'),
            'priority' => $query->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")->orderBy('due_date'),
            'title_asc' => $query->orderBy('title'),
            default => $query->orderBy('due_date'),
        };
        $query->orderBy('id');

        $paginator = $query->paginate($this->perPage($request, 10, 100));

        return $this->paginated($paginator, AssignmentResource::class);
    }

    public function store(AssignmentRequest $request)
    {
        $data = $request->validated();
        unset($data['attachment']);

        $data['status'] = $data['status'] ?? 'pending';
        $data['priority'] = $data['priority'] ?? 'medium';
        $data['completed_at'] = $data['status'] === 'completed' ? Carbon::now() : null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $data['attachment_path'] = $file->store('assignments/'.$request->user()->id, 'public');
            $data['attachment_name'] = $file->getClientOriginalName();
        }

        $assignment = $request->user()->assignments()->create($data);

        return $this->created(new AssignmentResource($assignment->load('subject')), 'Assignment created successfully.');
    }

    public function show(Request $request, Assignment $assignment)
    {
        $this->owned($request, $assignment);

        return $this->ok(new AssignmentResource($assignment->load('subject')));
    }

    public function update(AssignmentRequest $request, Assignment $assignment)
    {
        $this->owned($request, $assignment);

        $data = $request->validated();
        unset($data['attachment']);

        if (array_key_exists('status', $data)) {
            if ($data['status'] === 'completed' && $assignment->status !== 'completed') {
                $data['completed_at'] = Carbon::now();
            } elseif ($data['status'] !== 'completed') {
                $data['completed_at'] = null;
            }
        }

        DB::transaction(function () use ($request, $assignment, &$data) {
            if ($request->hasFile('attachment')) {
                $oldPath = $assignment->attachment_path;
                $file = $request->file('attachment');
                $data['attachment_path'] = $file->store('assignments/'.$request->user()->id, 'public');
                $data['attachment_name'] = $file->getClientOriginalName();
                if ($oldPath) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $assignment->update($data);
        });

        return $this->ok(new AssignmentResource($assignment->fresh()->load('subject')), 'Assignment updated successfully.');
    }

    public function updateStatus(AssignmentStatusRequest $request, Assignment $assignment)
    {
        $this->owned($request, $assignment);

        $status = $request->validated('status');

        $assignment->update([
            'status' => $status,
            'completed_at' => $status === 'completed' ? ($assignment->completed_at ?? Carbon::now()) : null,
        ]);

        return $this->ok(
            new AssignmentResource($assignment->fresh()->load('subject')),
            'Assignment marked as '.str_replace('_', ' ', $status).'.'
        );
    }

    public function destroy(Request $request, Assignment $assignment)
    {
        $this->owned($request, $assignment);

        $path = $assignment->attachment_path;
        $title = $assignment->title;

        DB::transaction(function () use ($assignment) {
            $assignment->delete();
        });

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return $this->ok(null, 'Assignment "'.$title.'" deleted.');
    }
}
