<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orWhereNull('user_id')
            ->latest()
            ->get();
        return view('notifications', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notif = Notification::findOrFail($id);
        if ($notif->user_id === null || $notif->user_id === auth()->id()) {
            $notif->update(['is_read' => true]);
        }
        return back();
    }
}