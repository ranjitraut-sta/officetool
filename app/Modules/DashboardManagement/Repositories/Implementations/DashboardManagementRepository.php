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

        // Total Users
        $totalUsers = DB::table('users')->count();

        // Active / Inactive Users
        $activeUsers = DB::table('users')->where('status', 1)->count();
        $inactiveUsers = $totalUsers - $activeUsers;

        // New Registrations
        $newRegistrationsToday = DB::table('users')
            ->whereDate('created_at', $now->toDateString())
            ->count();

        $newRegistrationsThisWeek = DB::table('users')
            ->whereBetween('created_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])
            ->count();

        $newRegistrationsThisMonth = DB::table('users')
            ->whereBetween('created_at', [$startOfMonth, $now])
            ->count();

        // Monthly Growth
        $newRegistrationsPrevMonth = DB::table('users')
            ->whereBetween('created_at', [$startOfPrevMonth, $endOfPrevMonth])
            ->count();

        $increasePercent = $newRegistrationsPrevMonth > 0
            ? round((($newRegistrationsThisMonth - $newRegistrationsPrevMonth) / $newRegistrationsPrevMonth) * 100, 2)
            : 100;

        // Role Breakdown
        $roleCounts = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')  // join roles table
            ->select('roles.name as role_name', DB::raw('count(*) as count'))
            ->groupBy('roles.name')
            ->pluck('count', 'role_name')  // returns ['Student' => 900, 'Instructor' => 300, ...]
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


}
