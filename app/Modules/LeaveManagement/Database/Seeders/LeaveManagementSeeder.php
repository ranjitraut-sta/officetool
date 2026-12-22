<?php

namespace App\Modules\LeaveManagement\Database\Seeders;

use App\Modules\LeaveManagement\Models\LeaveType;
use App\Modules\UserManagement\Models\Permission;
use App\Modules\UserManagement\Models\Role;
use App\Modules\UserManagement\Models\RoleHasPermission;
use Illuminate\Database\Seeder;

class LeaveManagementSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            [
                'name' => 'Annual Leave',
                'slug' => 'annual-leave',
                'max_days_per_year' => 20,
                'allowed_half_day' => true,
                'requires_reason' => true,
            ],
            [
                'name' => 'Casual Leave',
                'slug' => 'casual-leave',
                'max_days_per_year' => 12,
                'allowed_half_day' => true,
                'requires_reason' => true,
            ],
            [
                'name' => 'Sick Leave',
                'slug' => 'sick-leave',
                'max_days_per_year' => 10,
                'allowed_half_day' => true,
                'requires_reason' => false,
            ],
            [
                'name' => 'Special Leave',
                'slug' => 'special-leave',
                'max_days_per_year' => null,
                'allowed_half_day' => false,
                'requires_reason' => true,
            ],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::updateOrCreate(
                ['slug' => $leaveType['slug']],
                $leaveType + ['status' => 'active']
            );
        }

        $permissions = [
            ['name' => 'View My Leaves', 'action' => 'index', 'controller' => 'LeaveController', 'group_name' => 'leave'],
            ['name' => 'Create Leave', 'action' => 'create', 'controller' => 'LeaveController', 'group_name' => 'leave'],
            ['name' => 'Store Leave', 'action' => 'store', 'controller' => 'LeaveController', 'group_name' => 'leave'],
            ['name' => 'Show Leave', 'action' => 'show', 'controller' => 'LeaveController', 'group_name' => 'leave'],
            ['name' => 'Update Leave', 'action' => 'update', 'controller' => 'LeaveController', 'group_name' => 'leave'],
            ['name' => 'Cancel Leave', 'action' => 'cancel', 'controller' => 'LeaveController', 'group_name' => 'leave'],
            ['name' => 'View All Leaves', 'action' => 'index', 'controller' => 'AdminLeaveController', 'group_name' => 'leave_admin'],
            ['name' => 'Show Leave Details', 'action' => 'show', 'controller' => 'AdminLeaveController', 'group_name' => 'leave_admin'],
            ['name' => 'Approve Leave', 'action' => 'approve', 'controller' => 'AdminLeaveController', 'group_name' => 'leave_admin'],
            ['name' => 'Reject Leave', 'action' => 'reject', 'controller' => 'AdminLeaveController', 'group_name' => 'leave_admin'],
            ['name' => 'View Monthly Leave Report', 'action' => 'index', 'controller' => 'LeaveReportController', 'group_name' => 'leave_report'],
            ['name' => 'View User Leave Report', 'action' => 'users', 'controller' => 'LeaveReportController', 'group_name' => 'leave_report'],
            ['name' => 'View Single User Leave Report', 'action' => 'singleUser', 'controller' => 'LeaveReportController', 'group_name' => 'leave_report'],
        ];

        $superAdmin = Role::where('name', 'Super Admin')->first();

        foreach ($permissions as $permission) {
            $model = Permission::updateOrCreate(
                ['controller' => $permission['controller'], 'action' => $permission['action']],
                $permission
            );

            if ($superAdmin) {
                RoleHasPermission::firstOrCreate([
                    'role_id' => $superAdmin->id,
                    'permission_id' => $model->id,
                ]);
            }
        }
    }
}