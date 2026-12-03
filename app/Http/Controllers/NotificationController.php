<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(Notification $notification)
    {
        $notification->update(['is_read' => true]);

        // Only follow links that stay on this site.
        $link = $notification->link;
        if ($link && str_starts_with($link, '/') && ! str_starts_with($link, '//')) {
            return redirect($link);
        }

        return redirect()->route('dashboard');
    }

    public function getUnreadCount()
    {
        return response()->json(['count' => Notification::where('is_read', false)->count()]);
    }

    public function markAllAsRead(Request $request)
    {
        Notification::where('is_read', false)->update(['is_read' => true]);

        return $request->expectsJson()
            ? response()->json(['success' => true])
            : back()->with('success', 'All notifications marked as read.');
    }
}
