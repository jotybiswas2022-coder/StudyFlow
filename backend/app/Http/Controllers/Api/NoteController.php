<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\NoteRequest;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->notes()->with('subject');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('content', 'like', "%{$search}%");
            });
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->integer('subject_id'));
        }
        if ($request->boolean('pinned')) {
            $query->where('is_pinned', true);
        }

        $query->orderByDesc('is_pinned')->orderByDesc('updated_at');

        $paginator = $query->paginate($this->perPage($request, 12, 100));

        return $this->paginated($paginator, NoteResource::class);
    }

    public function store(NoteRequest $request)
    {
        $data = $request->validated();
        $data['is_pinned'] = (bool) ($data['is_pinned'] ?? false);

        $note = $request->user()->notes()->create($data);

        return $this->created(new NoteResource($note->load('subject')), 'Note created successfully.');
    }

    public function show(Request $request, Note $note)
    {
        $this->owned($request, $note);

        return $this->ok(new NoteResource($note->load('subject')));
    }

    public function update(NoteRequest $request, Note $note)
    {
        $this->owned($request, $note);

        $data = $request->validated();
        if (array_key_exists('is_pinned', $data)) {
            $data['is_pinned'] = (bool) $data['is_pinned'];
        }

        $note->update($data);

        return $this->ok(new NoteResource($note->fresh()->load('subject')), 'Note updated successfully.');
    }

    public function togglePin(Request $request, Note $note)
    {
        $this->owned($request, $note);

        $note->update(['is_pinned' => ! $note->is_pinned]);

        return $this->ok(
            new NoteResource($note->fresh()->load('subject')),
            $note->is_pinned ? 'Note pinned.' : 'Note unpinned.'
        );
    }

    public function destroy(Request $request, Note $note)
    {
        $this->owned($request, $note);

        $title = $note->title;
        $note->delete();

        return $this->ok(null, 'Note "'.$title.'" deleted.');
    }
}
