<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewApplicationSubmitted extends Notification
{
    use Queueable;

    public $application;

    /**
     * Create a new notification instance.
     */
    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Grant Application Submitted')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A new grant application has been submitted for review.')
            ->line('Grant: ' . $this->application->grant->title)
            ->line('Applicant: ' . $this->application->user->name)
            ->line('Email: ' . $this->application->user->email)
            ->line('Requested Amount: $' . number_format($this->application->requested_amount, 2))
            ->line('Submitted At: ' . $this->application->submitted_at->format('M d, Y H:i A'))
            ->action('Review Application', route('admin.applications.show', $this->application->id))
            ->line('Please review the application at your earliest convenience.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'application_id' => $this->application->id,
            'grant_title' => $this->application->grant->title,
            'applicant_name' => $this->application->user->name,
            'requested_amount' => $this->application->requested_amount,
        ];
    }
}