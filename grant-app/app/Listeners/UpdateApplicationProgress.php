<?php

namespace App\Listeners;

use App\Events\ApplicationStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateApplicationProgress implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(ApplicationStatusChanged $event): void
    {
        $application = $event->application;
        $newStatus = $event->newStatus;

        // Define progress mapping for different statuses
        $progressMapping = [
            'submitted' => 0,
            'under_review' => 50,
            'approved' => 100,
            'rejected' => 0,
        ];

        // Update progress based on new status
        $newProgress = $progressMapping[$newStatus] ?? 0;

        // Only update if progress is different
        if ($application->progress !== $newProgress) {
            $application->progress = $newProgress;
            $application->saveQuietly(); // Save without dispatching events again
        }
    }
}
