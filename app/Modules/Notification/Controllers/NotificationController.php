<?php

namespace App\Modules\Notification\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Notification\Services\Interfaces\NotificationServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    protected NotificationServiceInterface $service;

    public function __construct(NotificationServiceInterface $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return view('notification::index');
    }

    public function list(Request $request)
    {
        $userId = Auth::id();
        $perPage = (int) $request->input('per_page', 5);
        $filters = $request->only(['type']);

        $notifications = $this->service->paginateForUser($userId, $perPage, $filters);

        return response()->json([
            'status' => true,
            'notifications' => $notifications->items(),
            'current_page' => $notifications->currentPage(),
            'last_page' => $notifications->lastPage(),
            'per_page' => $notifications->perPage(),
            'total' => $notifications->total(),
        ]);
    }

    public function unreadCount()
    {
        $userId = Auth::id();
        $count = $this->service->countUnread($userId);

        return response()->json([
            'status' => true,
            'unread_count' => $count,
        ]);
    }

    public function markRead(int $id)
    {
        $userId = Auth::id();
        $success = $this->service->markAsRead($id, $userId);

        return response()->json([
            'status' => $success,
        ]);
    }

    public function markAllRead()
    {
        $userId = Auth::id();
        $this->service->markAllAsRead($userId);

        return response()->json([
            'status' => true,
        ]);
    }

    public function destroy(int $id)
    {
        $userId = Auth::id();
        $success = $this->service->deleteNotification($id, $userId);

        return response()->json([
            'status' => $success,
        ]);
    }
}
