<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Any logged-in user may open the list; the query shows only their own tasks.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Only the owner may view a task. Other users get 404, not 403,
     * so the app does not reveal which task IDs exist.
     */
    public function view(User $user, Task $task): Response
    {
        return $task->user->is($user) ? Response::allow() : Response::denyAsNotFound();
    }

    /**
     * Any logged-in user may create tasks.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only the owner may update a task.
     */
    public function update(User $user, Task $task): Response
    {
        return $task->user->is($user) ? Response::allow() : Response::denyAsNotFound();
    }

    /**
     * Deleting follows exactly the same rule as updating.
     */
    public function delete(User $user, Task $task): Response
    {
        return $this->update($user, $task);
    }
}
