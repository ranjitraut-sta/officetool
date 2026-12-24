# Notification Module

Generic in-app notification + email module. Works from any module — not just Leave.

## Features

- **In-app notification** — saved to `notifications` table, shown in the bell dropdown header, updates via AJAX polling (every 30s, no WebSocket server needed).
- **Email notification** — queued async via `SendNotificationListener implements ShouldQueue`, does not block the request.
- **Dynamic email template** — `emails/notification.blade.php` loops over any `$data` fields, so you can pass any fields you want.
- **Module-agnostic** — use from Leave, HR, Payroll, or any other module.

## Files

```
app/Modules/Notification/
├── Config/notification.php
├── Database/Migrations/2026_12_22_090000_create_notifications_table.php
├── Events/NotificationSent.php
├── Listeners/SendNotificationListener.php
├── Models/Notification.php
├── Providers/NotificationServiceProvider.php
├── Repositories/Interfaces/NotificationRepositoryInterface.php
├── Repositories/Implementations/NotificationRepository.php
├── Routes/web.php           # /admin/notifications/* API
├── Services/Interfaces/NotificationServiceInterface.php
├── Services/Implementations/NotificationService.php
└── Resources/views/
    ├── index.blade.php
    └── emails/
        └── notification.blade.php   # dynamic email template
```

## API routes (`/admin/notifications`)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/list?page=1&per_page=5` | Paginated notifications for logged-in user |
| GET | `/unread-count` | Unread count (bell badge) |
| GET | `/{id}/read` | Mark single notification as read |
| GET | `/mark-all-read` | Mark all as read |
| DELETE | `/{id}` | Delete a notification |

Frontend JS (`public/admin/assets/js/notification.js`) polls these endpoints automatically.

## Usage from any module

Inject `NotificationServiceInterface`:

```php
use App\Modules\Notification\Services\Interfaces\NotificationServiceInterface;

class SomeService
{
    protected NotificationServiceInterface $notificationService;

    public function __construct(NotificationServiceInterface $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function doSomething()
    {
        // Single user
        $this->notificationService->notifyUser(
            $userId,
            'leave_applied',
            'Leave Request Submitted',
            'Your leave request from 2026-12-24 to 2026-12-25 has been submitted.',
            [
                'leave_type_name' => 'Sick Leave',
                'start_date' => '2026-12-24',
                'end_date' => '2026-12-25',
                'days' => 2.00,
                'action_by_name' => 'John Doe',
            ]
        );

        // Multiple users
        $this->notificationService->notify(
            $adminUsers,
            'leave_applied',
            'New Leave Request Submitted',
            'A new leave request is pending your approval.',
            $data
        );
    }
}
```

## What happens on `notifyUser`

1. Saves to `notifications` table **synchronously** — bell shows immediately.
2. Dispatches `NotificationSent` event → `SendNotificationListener` (queued, `ShouldQueue`) sends email async — does not block.

## Run queued emails

```
php artisan queue:work
```

Queue connection is `database` (see `.env`: `QUEUE_CONNECTION=database`).

## Tables

- `notifications` — id, user_id, type, title, message, data (json), read_at, timestamps
- `jobs` — Laravel queue jobs table (created via `php artisan queue:table`)

## Registration

Auto-registered via `AppServiceProvider.php` — scans `app/Modules/*/Providers/*ServiceProvider`. No changes needed in `config/app.php`.
