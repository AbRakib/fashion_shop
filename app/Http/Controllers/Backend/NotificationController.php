<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;

class NotificationController extends Controller {
    public function index() {
        $unread = AdminNotification::whereNull('read_at');
        return response()->json([
            'count' => (clone $unread)->count(),
            'notifications' => AdminNotification::latest('id')->limit(4)->get()->map(fn ($notification) => [
                'id' => $notification->id,
                'order_id' => $notification->order_id,
                'message' => $notification->message,
                'time' => $notification->created_at->diffForHumans(),
                'url' => route('backend.order.edit', $notification->order_id),
            ]),
        ]);
    }

    public function markOrderRead($orderId) {
        AdminNotification::where('order_id', $orderId)->whereNull('read_at')->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }

    public function markAllRead() {
        AdminNotification::whereNull('read_at')->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    }
}
