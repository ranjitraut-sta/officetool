<?php

namespace App\Modules\AuthManagement\Services\Implementations;

use App\Core\Services\Implementation\BaseService;
use App\Modules\AuthManagement\Repositories\Interfaces\LoginRepositoryInterface;
use App\Modules\AuthManagement\Services\Interfaces\AuthServiceInterface;
use App\Modules\AuthManagement\Services\Interfaces\LoginServiceInterface;
use App\Modules\UserManagement\Enums\userStatausEnum;
use App\Modules\UserManagement\Helpers\UserAgentHelper;
use App\Modules\UserManagement\Repositories\Implementations\UserLoginRepository;
use App\Modules\UserManagement\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class LoginService extends BaseService implements LoginServiceInterface
{
    protected $userRepository;
    protected $userLoginRepository;
    protected $authService;


    public function __construct(
        LoginRepositoryInterface $repository,
        UserRepositoryInterface $userRepository,
        UserLoginRepository $userLoginRepository,
        AuthServiceInterface $authService
    ) {
        parent::__construct($repository);
        $this->userRepository = $userRepository;
        $this->userLoginRepository = $userLoginRepository;
        $this->authService = $authService;
    }

    public function checkLoginCredential($request, $type)
    {
        return $this->handleLoginCheck($request, $type); // false = not an app user
    }

    private function handleLoginCheck($request, bool $expectedAppUser)
    {
        $result = $this->repository->checkLoginCredential($request);

        if ($result['status'] === 'fail') {
            return [
                'status' => 'fail',
                'message' => 'Credentials do not match.'
            ];
        }

        // Check if user type matches the expected type
        if ((bool) $result['is_app_user'] !== $expectedAppUser) {
            Auth::logout();

            return [
                'status' => 'fail',
                'message' => 'You are not authorized to log in via this platform.'
            ];
        }

        // Store last login time
        if (!empty($result['id'])) {
            $this->userRepository->keepLastLogin($result['id']);
        }

        return [
            'status' => 'success',
            'message' => 'Login successful.'
        ];
    }


    public function login($request): array
    {
        // Already logged in
        if ($this->authService->isUserAlreadyLoggedIn($request->name)) {
            return [
                'status' => false,
                'type' => 'error',
                'message' => 'This account is already active on another device.',
            ];
        }

        // Invalid username/password
        if (!Auth::attempt($request->only('name', 'password'))) {
            return [
                'status' => false,
                'type' => 'error',
                'message' => 'Invalid login details. Please check your username and password.',
            ];
        }

        $user = Auth::user();

        $status = UserStatausEnum::from($user->status);

        // Only active users can login
        if ($status !== UserStatausEnum::Active) {

            Auth::logout();

            return [
                'status' => false,
                'type' => 'error',
                'message' => $status->loginMessage(),
            ];
        }

        // Update last login
        $user->update([
            'last_login' => now(),
            'is_logged_in' => 1,
        ]);

        // Login history
        $this->userLoginRepository->createRecord(array_merge([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'login_at' => now(),
        ], UserAgentHelper::parse($request)));

        return [
            'status' => true,
            'type' => 'success',
            'message' => 'Login successful.',
            'redirect' => $user->id == 1
                ? 'adminLayout'
                : 'user.dashboard.index',
        ];
    }

}
