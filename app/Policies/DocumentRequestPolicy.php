<?php

namespace App\Policies;

use App\Models\DocumentRequest;
use App\Models\User;

class DocumentRequestPolicy
{
    public function view(User $user, DocumentRequest $doc): bool
    {
        return $user->role === 'admin' || $doc->user_id === $user->id;
    }

    public function update(User $user, DocumentRequest $doc): bool
    {
        return $doc->user_id === $user->id
            && $doc->status === 'pending';
    }

    public function delete(User $user, DocumentRequest $doc): bool
    {
        return $user->role === 'admin'
            || ($doc->user_id === $user->id && $doc->status === 'pending');
    }

    public function review(User $user): bool
    {
        return $user->role === 'admin';
    }
}
