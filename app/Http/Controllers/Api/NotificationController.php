<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $notifications = AppNotification::query()
            ->where('user_id', $userId)
            ->latest()
            ->limit(20)
            ->get();

        $unreadCount = AppNotification::query()
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'data' => $notifications->map(fn (AppNotification $notification): array => $this->transformNotification($notification))->values(),
            'unreadCount' => $unreadCount,
        ]);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $count = AppNotification::query()
            ->where('user_id', (int) $request->user()->id)
            ->where('is_read', false)
            ->count();

        return response()->json(['unreadCount' => $count]);
    }

    public function readAll(Request $request): JsonResponse
    {
        AppNotification::query()
            ->where('user_id', (int) $request->user()->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return response()->json(['message' => 'Notifications marked as read.']);
    }

    private function transformNotification(AppNotification $notification): array
    {
        return [
            'id' => $notification->id,
            'title' => $notification->title,
            'body' => $notification->body,
            'type' => $notification->type,
            'isRead' => (bool) $notification->is_read,
            'readAt' => optional($notification->read_at)->toIso8601String(),
            'createdAt' => optional($notification->created_at)->toIso8601String(),
            'payload' => $notification->payload ?? [],
        ];
    }
}
