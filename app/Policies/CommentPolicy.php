<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;

class CommentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Ticket $ticket): bool
    {
        return Gate::forUser($user)->allows('view', $ticket);
    }

    public function view(User $user, Comment $comment): bool
    {
        return Gate::forUser($user)->allows('view', $comment->ticket);
    }

    public function create(User $user, Ticket $ticket): bool
    {
        return Gate::forUser($user)->allows('comment', $ticket);
    }

    public function update(User $user, Comment $comment): bool
    {
        return false;
    }

    public function delete(User $user, Comment $comment): bool
    {
        return false;
    }
}
