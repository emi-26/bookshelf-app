<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Notifications\DatabaseNotification;

class NotificationPolicy
{
    /**
     * ログインユーザー自身の通知のみ既読化を許可する。
     */
    public function read(
        User $user,
        DatabaseNotification $notification
    ): Response {
        return $notification->notifiable_type === $user->getMorphClass()
            && $notification->notifiable_id === $user->id
                ? Response::allow()
                : Response::denyAsNotFound();
    }
}
