<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('ams.tickets', function ($user) {
    return $user->can('tickets.view');
});

Broadcast::channel('ams.users.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('ams.assets', function ($user) {
    return $user->can('assets.view');
});

Broadcast::channel('ams.work-orders', function ($user) {
    return $user->can('work-orders.view');
});

Broadcast::channel('ams.inventory', function ($user) {
    return $user->can('inventory.view');
});

Broadcast::channel('ams.suppliers', function ($user) {
    return $user->can('suppliers.manage') || $user->can('inventory.view');
});

Broadcast::channel('ams.users', function ($user) {
    return $user->can('users.manage')
        || $user->can('assets.view')
        || $user->can('tickets.view')
        || $user->can('tickets.create')
        || $user->can('work-orders.view');
});
