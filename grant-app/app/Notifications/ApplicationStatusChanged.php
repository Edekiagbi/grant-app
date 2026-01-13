<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChanged extends Notification
{
    use Queueable;

    public $application;
    public $status;

    /**
     * Create a new notification instance.
     */
    public function __construct(Application $application, string $status)
    {
        $this->application = $application;
        $this->status = $status;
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
        $message = new MailMessage();
        
        switch ($this->status) {
            case 'submitted':
                return $message
                    ->subject('Grant Application Received')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('Your grant application has been received and is being processed.')
                    ->line('Grant: ' . $this->application->grant->title)
                    ->line('Requested Amount: $' . number_format($this->application->requested_amount, 2))
                    ->line('We will review your application and notify you of any status changes.')
                    ->action('View Application', route('applicant.applications.show', $this->application->id))
                    ->line('Thank you for applying!');

            case 'under_review':
                return $message
                    ->subject('Your Grant is Currently Under Review')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('Good news! Your grant application is now under review.')
                    ->line('Grant: ' . $this->application->grant->title)
                    ->line('Our review team is carefully evaluating your application.')
                    ->line('You will receive another notification once a decision has been made.')
                    ->action('View Application', route('applicant.applications.show', $this->application->id))
                    ->line('We appreciate your patience.');

            case 'approved':
                return $message
                    ->subject('Congratulations! Your Grant Application Has Been Approved')
                    ->greeting('Congratulations ' . $notifiable->name . '!')
                    ->line('We are pleased to inform you that your grant application has been approved.')
                    ->line('Grant: ' . $this->application->grant->title)
                    ->line('Approved Amount: $' . number_format($this->application->requested_amount, 2))
                    ->line('You will receive further instructions regarding the disbursement process.')
                    ->action('View Application', route('applicant.applications.show', $this->application->id))
                    ->line('Congratulations once again!');

            case 'rejected':
                return $message
                    ->subject('Update on Your Grant Application')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('We have completed the review of your grant application.')
                    ->line('Grant: ' . $this->application->grant->title)
                    ->line('After careful consideration, we regret to inform you that your application was not approved at this time.')
                    ->lineIf($this->application->review_notes, 'Reason: ' . $this->application->review_notes)
                    ->line('We encourage you to apply again in the future.')
                    ->action('View Application', route('applicant.applications.show', $this->application->id))
                    ->line('Thank you for your interest in our grant programs.');

            default:
                return $message
                    ->subject('Grant Application Update')
                    ->line('Your application status has been updated.')
                    ->line('New status: ' . ucfirst(str_replace('_', ' ', $this->status)));
        }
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
            'status' => $this->status,
        ];
    }
}