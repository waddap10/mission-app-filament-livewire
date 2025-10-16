<?php

namespace App\Notifications;

use App\Models\Mission;
use Filament\Notifications\Notification as FilamentNotification;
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
        return FilamentNotification::make()
            ->title('New Mission Assigned')
            ->body("You have a new mission at {$this->mission->venue->name}")
            ->icon('heroicon-o-clipboard-document-list')
            ->iconColor('success')
            ->getDatabaseMessage();
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'mission_id' => $this->mission->id,
            'title' => 'New Mission Assigned',
            'message' => "You have a new mission at {$this->mission->venue->name}",
        ]);
    }
}
