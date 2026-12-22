<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $this->notifications->generate($user);

        $query = $user->notifications()->orderByDesc('created_at');

        if ($request->query('filter') === 'unread') {
            $query->whereNull('read_at');
        }

        $paginator = $query->paginate($this->perPage($request, 15, 100));

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => NotificationResource::collection($paginator->items())->resolve(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    public function unreadCount(Request $request)
    {
        $user = $request->user();
        $this->notifications->generate($user);

        return $this->ok(['unread_count' => $user->unreadNotifications()->count()]);
    }

    public function markAsRead(Request $request, string $notification)
    {
        $user = $request->user();
        $record = $user->notifications()->where('id', $notification)->firstOrFail();

        if ($record->read_at === null) {
            $record->markAsRead();
        }

        return $this->ok([
            'notification' => new NotificationResource($record->fresh()),
            'unread_count' => $user->unreadNotifications()->count(),
        ], 'Notification marked as read.');
    }

    public function markAllAsRead(Request $request)
    {
        $user = $request->user();
        $user->unreadNotifications->markAsRead();

        return $this->ok(['unread_count' => 0], 'All notifications marked as read.');
    }

    public function destroy(Request $request, string $notification)
    {
        $user = $request->user();
        $record = $user->notifications()->where('id', $notification)->firstOrFail();
        $this->rememberDismissed($user->id, [$record->data['key'] ?? null]);
        $record->delete();

        return $this->ok(['unread_count' => $user->unreadNotifications()->count()], 'Notification deleted.');
    }

    public function clearAll(Request $request)
    {
        $user = $request->user();
        $keys = $user->notifications()->get()->map(fn ($n) => $n->data['key'] ?? null)->filter()->all();
        $this->rememberDismissed($user->id, $keys);
        $user->notifications()->delete();

        return $this->ok(['unread_count' => 0], 'All notifications cleared.');
    }

    /**
     * Remember deleted notification keys so they are not generated again,
     * and clean up old dismissal records.
     *
     * @param  array<int, string|null>  $keys
     */
    private function rememberDismissed(int $userId, array $keys): void
    {
        $now = Carbon::now();
        $rows = [];
        foreach (array_unique(array_filter($keys)) as $key) {
            $rows[] = [
                'user_id' => $userId,
                'notification_key' => $key,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('dismissed_notifications')->insertOrIgnore($chunk);
        }

        DB::table('dismissed_notifications')
            ->where('user_id', $userId)
            ->where('created_at', '<', $now->copy()->subDays(60))
            ->delete();
    }
}
