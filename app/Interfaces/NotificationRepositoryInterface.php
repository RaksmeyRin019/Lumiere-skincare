<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface NotificationRepositoryInterface
{
    public function getNotifications(int $userId): LengthAwarePaginator;

    public function getUnreadNotifications(int $userId): LengthAwarePaginator;

    public function getUnreadCount(int $userId): int;

    public function markAsRead(int $userId, string $notificationId): bool;

    public function markAllAsRead(int $userId): int;

    public function deleteNotification(int $userId, string $notificationId): bool;
}
