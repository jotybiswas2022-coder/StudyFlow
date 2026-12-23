<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminUserResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Site-wide overview for the admin panel.
     */
    public function overview(Request $request)
    {
        $now = now();

        $studyMinutes = (int) DB::table('study_sessions')
            ->where('completed', true)
            ->where('session_type', 'focus')
            ->sum('duration_minutes');

        $stats = [
            'users' => User::count(),
            'admins' => User::where('is_admin', true)->count(),
            'new_users_7d' => User::where('created_at', '>=', $now->copy()->subDays(7))->count(),
            'subjects' => DB::table('subjects')->count(),
            'study_plans' => DB::table('study_plans')->count(),
            'assignments' => DB::table('assignments')->count(),
            'exams' => DB::table('exams')->count(),
            'notes' => DB::table('notes')->count(),
            'study_sessions' => DB::table('study_sessions')->count(),
            'study_minutes' => $studyMinutes,
            'contacts' => DB::table('contacts')->count(),
        ];

        $recentUsers = User::query()
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => (bool) $user->is_admin,
                'created_at' => $user->created_at?->toIso8601String(),
            ])
            ->values();

        $recentContacts = DB::table('contacts')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(fn ($row) => [
                'id' => $row->id,
                'name' => $row->name,
                'email' => $row->email,
                'message' => $row->message,
                'created_at' => $row->created_at ? \Illuminate\Support\Carbon::parse($row->created_at)->toIso8601String() : null,
            ])
            ->values();

        $topStudents = User::query()
            ->withSum(['studySessions as study_minutes' => fn ($q) => $q->counted()], 'duration_minutes')
            ->orderByDesc('study_minutes')
            ->limit(5)
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => (bool) $user->is_admin,
                'study_minutes' => (int) ($user->study_minutes ?? 0),
            ])
            ->values();

        return $this->ok([
            'stats' => $stats,
            'recent_users' => $recentUsers,
            'recent_contacts' => $recentContacts,
            'top_students' => $topStudents,
        ]);
    }

    /**
     * List all users with their usage counts.
     */
    public function users(Request $request)
    {
        $query = User::query()
            ->withCount(['subjects', 'assignments', 'exams', 'notes'])
            ->withSum(['studySessions as study_minutes' => fn ($q) => $q->counted()], 'duration_minutes');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $role = $request->query('role', '');
        if ($role === 'admin') {
            $query->where('is_admin', true);
        } elseif ($role === 'student') {
            $query->where('is_admin', false);
        }

        $query->orderByDesc('created_at')->orderByDesc('id');

        $paginator = $query->paginate($this->perPage($request, 10, 100));

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => AdminUserResource::collection($paginator->items())->resolve(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /**
     * Promote or demote a user.
     */
    public function updateAdmin(Request $request, User $user)
    {
        $data = $request->validate([
            'is_admin' => ['required', 'boolean'],
        ]);

        $makeAdmin = (bool) $data['is_admin'];

        if ((int) $user->id === (int) $request->user()->id) {
            return $this->fail('You cannot change your own admin access.', 422);
        }

        if (! $makeAdmin && $user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return $this->fail('At least one admin account must stay active.', 422);
        }

        $user->forceFill(['is_admin' => $makeAdmin])->save();

        return $this->ok(
            new UserResource($user->fresh()),
            $makeAdmin ? 'User is now an admin.' : 'Admin access removed from user.'
        );
    }

    /**
     * Delete a user and all of their data (cascade).
     */
    public function destroyUser(Request $request, User $user)
    {
        if ((int) $user->id === (int) $request->user()->id) {
            return $this->fail('You cannot delete your own account from the admin panel.', 422);
        }

        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return $this->fail('At least one admin account must stay active.', 422);
        }

        $avatarPath = $user->avatar_path;
        $user->tokens()->delete();
        $user->delete();

        if ($avatarPath) {
            Storage::disk('public')->deleteDirectory('avatars/'.$user->id);
            Storage::disk('public')->delete($avatarPath);
        }

        return $this->ok(null, 'User deleted successfully.');
    }

    /**
     * List contact messages sent from the public contact form.
     */
    public function contacts(Request $request)
    {
        $query = DB::table('contacts');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $query->orderByDesc('created_at')->orderByDesc('id');

        $paginator = $query->paginate($this->perPage($request, 8, 50));

        $items = collect($paginator->items())->map(fn ($row) => [
            'id' => $row->id,
            'name' => $row->name,
            'email' => $row->email,
            'message' => $row->message,
            'created_at' => $row->created_at ? \Illuminate\Support\Carbon::parse($row->created_at)->toIso8601String() : null,
        ])->values();

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
        ]);
    }

    /**
     * Delete one contact message.
     */
    public function destroyContact(int $contact)
    {
        $deleted = DB::table('contacts')->where('id', $contact)->delete();

        if (! $deleted) {
            return $this->fail('The requested message was not found.', 404);
        }

        return $this->ok(null, 'Message deleted successfully.');
    }
}
