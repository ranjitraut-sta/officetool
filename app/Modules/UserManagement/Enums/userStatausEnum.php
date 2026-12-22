<?php

namespace App\Modules\UserManagement\Enums;

enum userStatausEnum: int
{
    case Inactive = 0;
    case Active = 1;
    case Pending = 2;
    case Rejected = 4;
    case Suspended = 5;
    case confirmationPending = 6;

    public function label(): string
    {
        return match ($this) {
            self::Inactive => 'Inactive',
            self::Active => 'Active',
            self::Pending => 'Pending',
            self::Rejected => 'Rejected',
            self::Suspended => 'Suspended Account',
            self::confirmationPending => 'Confirmation Pending',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'bg-success',
            self::Inactive => 'bg-secondary',
            self::Pending => 'bg-warning',
            self::Rejected => 'bg-danger',
            self::Suspended => 'bg-dark',
            self::confirmationPending => 'bg-info',
        };
    }
    public function value(): string
    {
        return match ($this) {
            self::Active => 'active',
            self::Inactive => 'inactive',
            self::Pending => 'pending',
            self::Rejected => 'rejected',
            self::Suspended => 'suspended',
            self::confirmationPending => 'confirmationPending',
        };
    }

    public function loginMessage(): string
    {
        return match ($this) {
            self::Inactive =>
            'Your account is inactive. Please contact the administrator.',

            self::Pending =>
            'Please verify your email address before logging in.',

            self::Rejected =>
            'Your account has been rejected. Please contact the administrator.',

            self::Suspended =>
            'Your account has been suspended. Please contact the administrator.',

            self::confirmationPending =>
            'Your account is pending approval. Please wait for administrator approval.',

            self::Active =>
            'Login successful.',
        };
    }

    public static function fromValue(?int $value): ?self
    {
        return self::tryFrom($value);
    }

    public static function list(): array
    {
        return collect(self::cases())
            ->mapWithKeys(function ($case) {
                return [
                    $case->value => $case->label(),
                ];
            })
            ->toArray();
    }
}
