<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Job $job): bool
    {
        return (int) $job->user_id === (int) $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Job $job): bool
    {
        return (int) $job->user_id === (int) $user->id;
    }

    public function delete(User $user, Job $job): bool
    {
        return (int) $job->user_id === (int) $user->id;
    }
}
