<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AssignmentPolicy
{
    public function view(User $user, Assignment $assignment)
    {
        return $user->isAdmin() || $user->id === $assignment->student_id;
    }

    public function update(User $user, Assignment $assignment)
    {
        return $user->id === $assignment->student_id;
    }

    public function delete(User $user, Assignment $assignment)
    {
        return $user->isAdmin();
    }

    public function create(User $user)
    {
        return $user->isAdmin();
    }
}
