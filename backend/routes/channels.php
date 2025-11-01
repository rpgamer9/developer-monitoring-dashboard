<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Real-time channel for monitoring dashboard
Broadcast::channel('monitoring-dashboard', function ($user) {
    return $user !== null;
});

Broadcast::channel('developer-activities.{developerId}', function ($user, $developerId) {
    return (int) $user->id === (int) $developerId;
});