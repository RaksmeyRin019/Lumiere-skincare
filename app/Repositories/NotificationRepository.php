<?php

namespace App\Repositories;

use App\Interfaces\NotificationRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationRepository implements NotificationRepositoryInterface
{
    private function userNotifications(int $userId)
    {
        return User::findOrFail($userId)->notifications();
    }

    public function getNotifications(int $userId): LengthAwarePaginator
    {
        return $this->userNotifications($userId)
            ->latest()
            ->paginate(15);
    }

    public function getUnreadNotifications(int $userId): LengthAwarePaginator
    {
        return $this->userNotifications($userId)
            ->whereNull('read_at')
            ->latest()
            ->paginate(15);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->userNotifications($userId)
            ->whereNull('read_at')
            ->count();
    }

    public function markAsRead(int $userId, string $notificationId): bool
    {
        $notification = $this->userNotifications($userId)
            ->where('id', $notificationId)
            ->first();

        if (!$notification) {
            return false;
        }

        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        return true;
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->userNotifications($userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function deleteNotification(int $userId, string $notificationId): bool
    {
        $notification = $this->userNotifications($userId)
            ->where('id', $notificationId)
            ->first();

        if (!$notification) {
            return false;
        }

        return (bool) $notification->delete();
    }
}
