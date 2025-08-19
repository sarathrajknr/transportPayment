<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    /**
     * Return top 10 unread notifications for the logged-in user (Admin or Employee)
     */
    public function getNotifications()
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->take(20)
            ->get();

        $formatted = $notifications->map(function ($notification) {
            $data = $notification->data;
             // Use environment-specific base URL for development
            $baseUrl = app()->environment('local') ? 'http://127.0.0.1:8000' : config('app.url');
            $url = $data['url'] ?? $baseUrl . '/admin/vehicles/' . ($data['vehicle_id'] ?? '');

            return [

                'id' => $notification->id,
                'title' => $data['title'] ?? ($data['expiry_type'] ?? 'Vehicle') . ' Expiry',
                'message' => $data['message'] ?? 'No details available',
                'created_at' => $notification->created_at->toDateTimeString(),
                'read_at' => $notification->read_at,
                'url' => $url
            ];
        });

        return response()->json($formatted);

    }
    public function markAllAsRead()
    {
        if (Auth::check()) {
            Auth::user()->unreadNotifications->markAsRead();
            return response()->json(['success' => true]);
        }

        return response()->json(['error' => 'Unauthenticated'], 401);
    }
    public function markAsReadAndRedirect($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();

        if (!$notification) {
            return response()->json(['error' => 'Notification not found'], 404);
        }

        // Mark as read
        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        // Get the redirect URL from data (make sure it's passed in toArray())
        $url = $notification->data['url'] ?? '/admin/dashboard';
        \Log::info('markAsReadAndRedirect URL: ' . $url); // Debug

        return response()->json(['success' => true, 'redirect' => $url]);
    }


}
