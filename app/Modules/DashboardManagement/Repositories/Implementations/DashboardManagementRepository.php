<?php

namespace App\Modules\DashboardManagement\Repositories\Implementations;

use App\Core\Repositories\Implementation\BaseRepository;
use App\Modules\DashboardManagement\Models\DemoModel;
use App\Modules\DashboardManagement\Repositories\Interfaces\DashboardManagementRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DashboardManagementRepository extends BaseRepository implements DashboardManagementRepositoryInterface
{
    public function __construct(DemoModel $model)
    {
        return parent::__construct($model);
    }

    public function getAdminUserStats()
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfPrevMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfPrevMonth = $now->copy()->subMonth()->endOfMonth();

        $totalUsers = DB::table('users')->count();
        $activeUsers = DB::table('users')->where('status', 1)->count();
        $inactiveUsers = $totalUsers - $activeUsers;

        $newRegistrationsToday = DB::table('users')
            ->whereDate('created_at', $now->toDateString())
            ->count();

        $newRegistrationsThisWeek = DB::table('users')
            ->whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])
            ->count();

        $newRegistrationsThisMonth = DB::table('users')
            ->whereBetween('created_at', [$startOfMonth, $now])
            ->count();

        $newRegistrationsPrevMonth = DB::table('users')
            ->whereBetween('created_at', [$startOfPrevMonth, $endOfPrevMonth])
            ->count();

        $increasePercent = $newRegistrationsPrevMonth > 0
            ? round((($newRegistrationsThisMonth - $newRegistrationsPrevMonth) / $newRegistrationsPrevMonth) * 100, 2)
            : 100;

        $roleCounts = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->select('roles.name as role_name', DB::raw('count(*) as count'))
            ->groupBy('roles.name')
            ->pluck('count', 'role_name')
            ->toArray();

        return [
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'inactive_users' => $inactiveUsers,
            'new_registrations' => [
                'today' => $newRegistrationsToday,
                'this_week' => $newRegistrationsThisWeek,
                'this_month' => $newRegistrationsThisMonth,
            ],
            'monthly_growth' => [
                'current_month' => $newRegistrationsThisMonth,
                'previous_month' => $newRegistrationsPrevMonth,
                'increase_percent' => $increasePercent,
            ],
            'role_breakdown' => $roleCounts,
        ];
    }

    public function getLeaveStats()
    {
        $total = DB::table('leave_requests')->count();
        $pending = DB::table('leave_requests')->where('status', 'pending')->count();
        $approved = DB::table('leave_requests')->where('status', 'approved')->count();
        $rejected = DB::table('leave_requests')->where('status', 'rejected')->count();
        $cancelled = DB::table('leave_requests')->where('status', 'cancelled')->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'approved' => $approved,
            'rejected' => $rejected,
            'cancelled' => $cancelled,
        ];
    }

    public function getTaskStats()
    {
        $total = DB::table('tasks')->count();
        $pending = DB::table('tasks')->where('status', 'pending')->count();
        $inProgress = DB::table('tasks')->where('status', 'in_progress')->count();
        $completed = DB::table('tasks')->where('status', 'completed')->count();
        $cancelled = DB::table('tasks')->where('status', 'cancelled')->count();

        return [
            'total' => $total,
            'pending' => $pending,
            'in_progress' => $inProgress,
            'completed' => $completed,
            'cancelled' => $cancelled,
        ];
    }

    public function getMessageStats()
    {
        $total = DB::table('messages')->count();
        $unread = DB::table('messages')->whereNull('read_at')->count();
        $sent = DB::table('messages')->where('sender_id', auth()->id())->count();
        $received = DB::table('messages')->where('receiver_id', auth()->id())->count();

        return [
            'total' => $total,
            'unread' => $unread,
            'sent' => $sent,
            'received' => $received,
        ];
    }

    public function getCalendarStats()
    {
        $total = DB::table('calendar_events')->count();
        $upcoming = DB::table('calendar_events')
            ->where('start_date', '>=', now()->toDateString())
            ->count();
        $today = DB::table('calendar_events')
            ->where('start_date', now()->toDateString())
            ->count();

        return [
            'total' => $total,
            'upcoming' => $upcoming,
            'today' => $today,
        ];
    }

    public function getQrStats()
    {
        $total = DB::table('qr_records')->count();
        $active = DB::table('qr_records')->where('is_active', true)->count();
        $inactive = DB::table('qr_records')->where('is_active', false)->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
        ];
    }
}
