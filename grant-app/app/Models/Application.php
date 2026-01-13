<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Events\ApplicationStatusChanged as ApplicationStatusChangedEvent;
use App\Notifications\ApplicationStatusChanged;
use App\Notifications\NewApplicationSubmitted;
use App\Jobs\SendApplicationEmailNotification;
use App\Models\User;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'grant_id',
        'status',
        'progress',
        'requested_amount',
        'notes',
        'review_notes',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'notes' => 'array',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function grant()
    {
        return $this->belongsTo(Grant::class);
    }

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    public function isUnderReview(): bool
    {
        return $this->status === 'under_review';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function markAsUnderReview(): void
    {
        $oldStatus = $this->status;
        $this->status = 'under_review';
        $this->reviewed_at = now();
        $this->save();
        
        // Dispatch event for status change
        ApplicationStatusChangedEvent::dispatch($this, $oldStatus, 'under_review');
    }

    public function approve(?string $notes = null): void
    {
        $oldStatus = $this->status;
        $this->status = 'approved';
        $this->progress = 100;
        $this->review_notes = $notes;
        $this->reviewed_at = now();
        $this->save();
        
        // Dispatch event for status change
        ApplicationStatusChangedEvent::dispatch($this, $oldStatus, 'approved', $notes);
    }

    public function reject(string $reason): void
    {
        $oldStatus = $this->status;
        $this->status = 'rejected';
        $this->review_notes = $reason;
        $this->reviewed_at = now();
        $this->save();
        
        // Dispatch event for status change
        ApplicationStatusChangedEvent::dispatch($this, $oldStatus, 'rejected', $reason);
    }

    public static function getStatuses(): array
    {
        return ['submitted', 'under_review', 'approved', 'rejected'];
    }

    public static function createWithNotifications(array $data): self
    {
        $application = self::create($data);
        
        // Queue email notifications
        SendApplicationEmailNotification::dispatch($application, 'submitted', $application->user->email);
        
        // Notify all admin users
        $adminUsers = User::where('role', 'admin')->get();
        foreach ($adminUsers as $admin) {
            SendApplicationEmailNotification::dispatch($application, 'new_for_admin', $admin->email);
        }
        
        return $application;
    }

    public function getDocuments(): array
    {
        return $this->notes['documents'] ?? [];
    }

    public function hasDocuments(): bool
    {
        return !empty($this->notes['documents']);
    }

    public function getDocumentCount(): int
    {
        return count($this->getDocuments());
    }
}
