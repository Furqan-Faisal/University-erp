<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Latest few notifications for the bell dropdown, plus the unread count.
     */
  public function latest()
{
    $user = Auth::user();

    // Dropdown only shows unread ones — once read, they disappear from here
    // (the full history is always available on the "See All" page)
    $notifications = $user->unreadNotifications()->with('actor')->limit(8)->get();
    $unreadCount = $notifications->count();

    return response()->json([
        'notifications' => $notifications->map(fn ($n) => [
            'id' => $n->id,
            'title' => $n->title,
            'message' => $n->message,
            'link' => $n->data['link'] ?? null,
            'is_unread' => true,
            'created_at' => $n->created_at->diffForHumans(),
        ]),
        'unread_count' => $unreadCount,
    ]);
}

    /**
     * Full history page — unread first, then read, both newest first.
     */
    public function index()
    {
        $user = Auth::user();

        $notifications = $user->notifications()
            ->with('actor')
            ->orderByRaw('read_at IS NOT NULL') // unread (null) sorts first
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('shared.notifications.index', compact('notifications'));
    }

    public function markAsRead(\App\Models\Notification $notification)
    {
        abort_unless(
            $notification->notifiable_type === \App\Models\User::class && $notification->notifiable_id === Auth::id(),
            403
        );

        $notification->update(['read_at' => now()]);

        return back();
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
