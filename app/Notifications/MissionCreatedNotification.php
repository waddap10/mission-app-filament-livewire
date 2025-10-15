<?php

namespace App\Notifications;

use App\Models\Mission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class MissionCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Mission $mission) {}

    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'mission_id' => $this->mission->id,
            'title' => 'New Mission Assigned',
            'message' => "You have a new mission at {$this->mission->venue->name}",
            'scheduled_at' => $this->mission->scheduled_at,
        ];
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'mission_id' => $this->mission->id,
            'title' => 'New Mission Assigned',
            'message' => "You have a new mission at {$this->mission->venue->name}",
            'scheduled_at' => $this->mission->scheduled_at,
        ]);
    }
}
