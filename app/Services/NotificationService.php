<?php

namespace App\Services;

use App\Interfaces\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService implements NotificationServiceInterface
{
    public function __construct(
        protected NotificationRepositoryInterface $notificationRepository
    ) {}

    public function getNotifications(int $userId): LengthAwarePaginator
    {
        return $this->notificationRepository->getNotifications($userId);
    }

    public function getUnreadNotifications(int $userId): LengthAwarePaginator
    {
        return $this->notificationRepository->getUnreadNotifications($userId);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->notificationRepository->getUnreadCount($userId);
    }

    public function markAsRead(int $userId, string $notificationId): bool
    {
        return $this->notificationRepository->markAsRead($userId, $notificationId);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->notificationRepository->markAllAsRead($userId);
    }

    public function deleteNotification(int $userId, string $notificationId): bool
    {
        return $this->notificationRepository->deleteNotification(
            $userId,
            $notificationId
        );
    }
}
