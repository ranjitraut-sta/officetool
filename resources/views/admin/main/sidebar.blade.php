<div id="amdSidebar" class="amd-sidebar expanded shadow-sm">
    <div class="amd-logo ">
        <a href="{{ route('adminLayout') }}">
            <img src="https://amdsoft.com.np/wp-content/uploads/2024/10/amd-jpg-01.jpg" alt=""
                style="height: 40px; width: auto; object-fit: contain; ">
        </a>
    </div>
    <hr>

    {{-- Sidebar Menu Appended From A Components --}}
    @php
        $menuItems = [
            [
                'title' => 'Dashboard',
                'icon' => 'fas fa-home amd-icon-color4',
                'route' => 'adminLayout',
                'permission' => ['controller' => 'DashboardManagementController', 'method' => 'adminLayout'],
            ],

            [
                'title' => 'User Manage',
                'icon' => 'fas fa-user amd-icon-color6',
                'iconColor' => 'icon-color-7',
                'submenu' => [
                    [
                        'title' => 'Role',
                        'route' => 'role.index',
                        'route_pattern' => 'role.*',
                        'permission' => ['controller' => 'RoleController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'Permission',
                        'route' => 'permission.index',
                        'route_pattern' => 'permission.*',
                        'permission' => ['controller' => 'PermissionController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'Users',
                        'route' => 'user.index',
                        'route_pattern' => 'user.*',
                        'permission' => ['controller' => 'UserController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'General Settings',
                        'route' => 'handle.user.setting.index',
                        'route_pattern' => 'handle.user.setting.*',
                        'permission' => ['controller' => 'UserSettingController', 'method' => 'index'],
                    ],
                ],
            ],

            [
                'title' => 'Leave Management',
                'icon' => 'fas fa-calendar-check amd-icon-color4',
                'iconColor' => 'icon-color-7',
                'submenu' => [
                    [
                        'title' => 'My Leaves',
                        'route' => 'leave.index',
                        'route_pattern' => 'leave.*',
                        'permission' => ['controller' => 'MainLeaveController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'All Leaves',
                        'route' => 'admin.leave.index',
                        'route_pattern' => 'admin.leave.*',
                        'permission' => ['controller' => 'AdminLeaveController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'Single User Report',
                        'route' => 'admin.leave-report.users',
                        'route_pattern' => 'admin.leave-report/users*',
                        'permission' => ['controller' => 'LeaveReportController', 'method' => 'users'],
                    ],
                    [
                        'title' => 'Monthly Report',
                        'route' => 'admin.leave-report.index',
                        'route_pattern' => 'admin.leave-report.*',
                        'permission' => ['controller' => 'LeaveReportController', 'method' => 'index'],
                    ],
                ],
            ],

            [
                'title' => 'Task Management',
                'icon' => 'fas fa-tasks amd-icon-color4',
                'iconColor' => 'icon-color-7',
                'submenu' => [
                    [
                        'title' => 'My Tasks',
                        'route' => 'task.index',
                        'route_pattern' => 'task.index.*',
                        'permission' => ['controller' => 'TaskManagementController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'All Tasks',
                        'route' => 'task.all',
                        'route_pattern' => 'task.all.*',
                        'permission' => ['controller' => 'TaskManagementController', 'method' => 'all'],
                    ],
                ],
            ],

            [
                'title' => 'Office Calendar',
                'icon' => 'fas fa-calendar-alt amd-icon-color4',
                'iconColor' => 'icon-color-7',
                'submenu' => [
                    [
                        'title' => 'Calendar View',
                        'route' => 'calendar.calendar',
                        'route_pattern' => 'calendar.calendar.*',
                        'permission' => ['controller' => 'CalendarEventController', 'method' => 'calendar'],
                    ],
                    [
                        'title' => 'All Events',
                        'route' => 'calendar.index',
                        'route_pattern' => 'calendar.index.*',
                        'permission' => ['controller' => 'CalendarEventController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'Add Event',
                        'route' => 'calendar.create',
                        'route_pattern' => 'calendar.create.*',
                        'permission' => ['controller' => 'CalendarEventController', 'method' => 'create'],
                    ],
                ],
            ],

            [
                'title' => 'Internal Messaging',
                'icon' => 'fas fa-envelope amd-icon-color4',
                'iconColor' => 'icon-color-7',
                'submenu' => [
                    [
                        'title' => 'Inbox',
                        'route' => 'messaging.inbox',
                        'route_pattern' => 'messaging.inbox.*',
                        'permission' => ['controller' => 'InternalMessagingController', 'method' => 'inbox'],
                    ],
                    [
                        'title' => 'Sent',
                        'route' => 'messaging.sent',
                        'route_pattern' => 'messaging.sent.*',
                        'permission' => ['controller' => 'InternalMessagingController', 'method' => 'sent'],
                    ],
                    [
                        'title' => 'Compose',
                        'route' => 'messaging.create',
                        'route_pattern' => 'messaging.create.*',
                        'permission' => ['controller' => 'InternalMessagingController', 'method' => 'create'],
                    ],
                ],
            ],

            [
                'title' => 'Qr Generator',
                'icon' => 'fas fa-qrcode amd-icon-color10',
                'iconColor' => 'icon-color-6',
                'submenu' => [
                    [
                        'title' => 'Qr Generator',
                        'route' => 'qrgenerator.index',
                        'route_pattern' => 'qrgenerator.index.*',
                    ],
                ],
            ],

            [
                'title' => 'Media Library',
                'icon' => 'fas fa-photo-video amd-icon-color4',
                'iconColor' => 'icon-color-7',
                'submenu' => [
                    [
                        'title' => 'Media Library',
                        'route' => 'media-library.index',
                        'route_pattern' => 'media-library.*',
                        'permission' => ['controller' => 'MediaLibraryController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'Media Library Report',
                        'route' => 'library.report.index',
                        'route_pattern' => 'library.report.*',
                        'permission' => ['controller' => 'MediaLibraryReportController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'Settings',
                        'route' => 'library.settings.index',
                        'route_pattern' => 'library.settings.*',
                        'permission' => ['controller' => 'MediaLibrarySettingController', 'method' => 'index'],
                    ],
                ],
            ],

            [
                'title' => 'Core Settings',
                'icon' => 'fas fa-cog amd-icon-color6',
                'iconColor' => 'icon-color-6',
                'submenu' => [
                    [
                        'title' => 'General Setting',
                        'route' => 'setting.index',
                        'route_pattern' => 'setting.*',
                        'permission' => ['controller' => 'GeneralSettingController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'SMTP Configure',
                        'route' => 'smtp.index',
                        'route_pattern' => 'smtp.*',
                        'permission' => ['controller' => 'SMTPConfigureController', 'method' => 'index'],
                    ],
                    [
                        'title' => 'Our Features',
                        'route' => 'features.index',
                        'route_pattern' => 'features.*',
                        'permission' => ['controller' => 'GeneralSettingController', 'method' => 'features'],
                    ],
                    [
                        'title' => 'Theme Setting',
                        'route' => 'theme-settings.index',
                        'route_pattern' => 'theme-settings.*',
                        'permission' => ['controller' => 'ThemeSettingController', 'method' => 'index'],
                    ],
                ],
            ],
        ];
    @endphp

    <x-ui.sidebar-menu :items="$menuItems" />

</div>
