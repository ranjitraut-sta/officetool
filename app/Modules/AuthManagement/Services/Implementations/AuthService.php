<?php

namespace App\Modules\AuthManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\AuthManagement\Class\AuthSettings;
use App\Modules\AuthManagement\Repositories\Interfaces\AuthRepositoryInterface;
use App\Modules\AuthManagement\Services\Interfaces\AuthServiceInterface;
use App\Modules\UserManagement\Models\User;
use App\Modules\UserManagement\Services\Interfaces\UserServiceInterface;
use Illuminate\Support\Facades\Auth;

class AuthService extends BaseService implements AuthServiceInterface
{
    protected $userService;

    public function __construct(AuthRepositoryInterface $repository, UserServiceInterface $userService)
    {
        parent::__construct($repository);
        $this->userService = $userService;
    }

    public function sendResetLink($email, $view = null)
    {
        return $this->repository->sendResetLink($email, $view);
    }

    public function markLoggedIn()
    {
        $user = Auth::user();

        $user = User::where('id', $user->id)->first();
        $user::where('id', $user->id)->update(['is_logged_in' => 1]);

        return $user;
    }

    public function markLoggedOut()
    {
        $user = Auth::user();
        $user = User::where('id', $user->id)->first();
        $user::where('id', $user->id)->update(['is_logged_in' => 0]);

        Auth::logout();
    }

    public function isUserAlreadyLoggedIn($name): bool
    {
        // user can allow multiple login
        $checkMultipleLogin = AuthSettings::allowsMultipleDeviceLogin();

        if ($checkMultipleLogin) {
            return false;
        } else {
            $exists = $this->userService->isUserLoggedIn($name);

            return $exists;
        }
    }
}
