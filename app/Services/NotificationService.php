<?php

namespace App\Services;

use App\Models\AdminActivityLog;
use App\Models\User;
use App\Models\UserNotification;

class NotificationService
{
    public static function notifyUser(
        User $recipient,
        string $type,
        string $title,
        string $message,
        ?string $relatedType = null,
        ?int $relatedId = null,
        ?User $actor = null,
    ): UserNotification {
        return UserNotification::create([
            'user_id' => $recipient->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
            'sent_by' => $actor?->id,
        ]);
    }

    public static function logAdminAction(
        ?User $admin,
        string $action,
        ?string $targetType = null,
        ?int $targetId = null,
        ?string $responseMessage = null,
        ?string $details = null,
    ): AdminActivityLog {
        return AdminActivityLog::create([
            'admin_id' => $admin?->id,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'response_message' => $responseMessage,
            'details' => $details,
        ]);
    }
}
