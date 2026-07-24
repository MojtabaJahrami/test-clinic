<?php

namespace App\Services;

use App\Models\WaitingList;
use App\Notifications\WaitingListSlotOpened;
use Carbon\Carbon;

class WaitingListService
{
    public function notifyFirstInLine(int $doctorProfileId, Carbon $date): void
    {
        $entry = WaitingList::query()
            ->where('doctor_profile_id', $doctorProfileId)
            ->whereDate('preferred_date', $date)
            ->whereNull('notified_at')
            ->orderBy('priority')
            ->orderBy('created_at')
            ->first();

        if (! $entry) return;

        $entry->update(['notified_at' => now()]);
        $entry->patientProfile?->user?->notify(new WaitingListSlotOpened($entry));
    }
}
