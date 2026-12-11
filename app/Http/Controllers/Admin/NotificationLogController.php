<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Services\PdfExportService;

class NotificationLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::with('actor', 'notifiable')->orderByDesc('created_at');

        // Optional filters, so Admin can narrow down a huge list
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $notifications = $query->paginate(10);

        // For the filter dropdown
        $types = Notification::select('type')->distinct()->pluck('type');

        return view('admin.notification-log.index', compact('notifications', 'types'));
    }

    public function exportPdf(Request $request)
    {
        $query = Notification::with('actor', 'notifiable')->orderByDesc('created_at');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $notifications = $query->paginate(10)->appends($request->query());

        $headers = ['Type', 'Title', 'Sent By', 'Sent To', 'Status', 'Date'];

        $rows = collect($notifications->items())->map(fn ($n) => [
            str_replace('_', ' ', $n->type),
            $n->title,
            $n->actor->name ?? 'System',
            $n->notifiable->name ?? '-',
            $n->read_at ? 'Read' : 'Unread',
            $n->created_at->format('d M Y, h:i A'),
        ])->toArray();

        return app(PdfExportService::class)->export(
            title: 'Notification Log',
            headers: $headers,
            rows: $rows,
            filename: 'notification-log-' . now()->format('Y-m-d_H-i-s'),
        );
    }
}
