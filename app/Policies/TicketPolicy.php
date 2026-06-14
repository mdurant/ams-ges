<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('tickets.view') || $user->can('tickets.create');
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->can('tickets.view')
            || $ticket->requester_id === $user->id
            || $ticket->assignee_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('tickets.create');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->can('tickets.update') || $ticket->assignee_id === $user->id;
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->can('tickets.assign');
    }

    public function close(User $user, Ticket $ticket): bool
    {
        return $user->can('tickets.close') || $ticket->requester_id === $user->id;
    }
}
