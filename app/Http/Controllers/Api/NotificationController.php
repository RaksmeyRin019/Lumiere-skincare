<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NotificationServiceInterface;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationServiceInterface $notificationService
    ) {}

    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->notificationService->getNotifications(
                $request->user()->id
            ),
        ]);
    }

    public function unread(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->notificationService->getUnreadNotifications(
                $request->user()->id
            ),
        ]);
    }

    public function unreadCount(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'unread_count' => $this->notificationService->getUnreadCount(
                    $request->user()->id
                ),
            ],
        ]);
    }

    public function markAsRead(Request $request, string $id)
    {
        $result = $this->notificationService->markAsRead(
            $request->user()->id,
            $id
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read.',
        ]);
    }

    public function markAllAsRead(Request $request)
    {
        $count = $this->notificationService->markAllAsRead(
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read.',
            'data' => [
                'updated_count' => $count,
            ],
        ]);
    }

    public function destroy(Request $request, string $id)
    {
        $result = $this->notificationService->deleteNotification(
            $request->user()->id,
            $id
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted successfully.',
        ]);
    }
}
