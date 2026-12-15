<?php

namespace App\Policies;

use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AttachmentPolicy
{
    public function viewAny(User $user, Ticket $ticket): bool
    {
        return Gate::forUser($user)->allows('view', $ticket);
    }

    public function view(User $user, Attachment $attachment): bool
    {
        return Gate::forUser($user)->allows('view', $attachment->ticket);
    }

   
    public function create(User $user, Ticket $ticket): bool
    {
        return Gate::forUser($user)->allows('comment', $ticket);
    }

    public function update(User $user, Attachment $attachment): bool
    {
        return false;
    }

    public function delete(User $user, Attachment $attachment): bool
    {
        return false;
    }
}
