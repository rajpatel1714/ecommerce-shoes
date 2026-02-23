<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get all notifications
        $notifications = $user->notifications()->latest()->get();

        // Mark unread as read
        $user->unreadNotifications->markAsRead();

        return view('notifications.index', compact('notifications'));
    }
}
