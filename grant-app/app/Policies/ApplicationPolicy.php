<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ApplicationPolicy
{
    /**
     * Determine if the user can view any applications.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can view the application.
     */
    public function view(User $user, Application $application): bool
    {
        return $user->id === $application->user_id || $user->role === 'admin';
    }

    /**
     * Determine if the user can create applications.
     */
    public function create(User $user): bool
    {
        return $user->role === 'applicant';
    }

    /**
     * Determine if the user can update the application.
     */
    public function update(User $user, Application $application): bool
    {
        return $user->id === $application->user_id || $user->role === 'admin';
    }

    /**
     * Determine if the user can update the application status.
     */
    public function updateStatus(User $user, Application $application): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can delete the application.
     */
    public function delete(User $user, Application $application): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can approve the application.
     */
    public function approve(User $user, Application $application): bool
    {
        return $user->role === 'admin' && $application->status !== 'approved';
    }

    /**
     * Determine if the user can reject the application.
     */
    public function reject(User $user, Application $application): bool
    {
        return $user->role === 'admin' && $application->status !== 'rejected';
    }
}
