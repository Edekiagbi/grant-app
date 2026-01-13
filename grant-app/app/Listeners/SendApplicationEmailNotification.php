<?php

namespace App\Listeners;

use App\Events\ApplicationStatusChanged;
use App\Mail\ApplicationStatusChangedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendApplicationEmailNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(ApplicationStatusChanged $event): void
    {
        $application = $event->application;
        $newStatus = $event->newStatus;
        $notes = $event->notes;

        // Send email to applicant
        Mail::to($application->user->email)
            ->send(new ApplicationStatusChangedMail($application, $newStatus, $notes));

        // If approved, also send to admin users for notification
        if ($newStatus === 'approved') {
            $adminUsers = \App\Models\User::where('role', 'admin')->get();
            
            foreach ($adminUsers as $admin) {
                Mail::to($admin->email)
                    ->send(new ApplicationStatusChangedMail($application, $newStatus, $notes, true));
            }
        }
    }
}
