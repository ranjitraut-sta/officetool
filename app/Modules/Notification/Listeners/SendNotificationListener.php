<?php

namespace App\Modules\Notification\Listeners;

use App\Modules\Notification\Events\NotificationSent;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendNotificationListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(NotificationSent $event): void
    {
        $user = User::find($event->userId);

        if (! $user || ! $user->email) {
            return;
        }

        Mail::send('notification::emails.notification', [
            'title' => $event->title,
            'body' => $event->body,
            'user' => $user,
            'data' => $event->data,
        ], function ($mail) use ($user, $event) {
            $mail->to($user->email)->subject($event->title);
        });
    }
}
