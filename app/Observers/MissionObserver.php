<?php

namespace App\Observers;

use App\Models\Mission;
use App\Notifications\MissionCreatedNotification;

class MissionObserver
{
    public function created(Mission $mission): void
    {
        // Load relationships
        $mission->load(['worker', 'venue']);

        // Notify the assigned worker
        $mission->worker->notify(new MissionCreatedNotification($mission));

        // Notify the leader of the venue
        $leader = $mission->venue->leader;
        if ($leader) {
            $leader->notify(new MissionCreatedNotification($mission));
        }
    }
}
