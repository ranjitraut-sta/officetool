<?php

namespace App\Modules\UserManagement\Services\Implementations;

use App\Modules\AuthManagement\Class\AuthSettings;
use App\Modules\UserManagement\Class\UserSettingHelper;
use App\Modules\UserManagement\Class\Varification;
use App\Modules\UserManagement\Enums\userStatausEnum;
use App\Modules\UserManagement\Models\UserSetting;
use App\Modules\UserManagement\Services\Interfaces\UserServiceInterface;
use Exception;
use Illuminate\Support\Facades\DB;

class RegisterUserService
{
    protected $userService;

    public function __construct(UserServiceInterface $userService)
    {
        $this->userService = $userService;
    }

    public function prepareRegisterData(): array
    {
        $data = [];

        $headerTitle = 'Register';
        $provinces = DB::table('provinces')->get();

        $canUserRegisterPublically = UserSettingHelper::canUserRegisterPublicly();
        $canUserForgetThePassword = UserSettingHelper::canUserForgetPassword();
        $allowsEmailVerification = AuthSettings::allowsEmailVerification();


        return [
            'header_title' => $headerTitle,
            'provinces' => $provinces,
            'canUserRegisterPublically' => $canUserRegisterPublically,
            'canUserForgetThePassword' => $canUserForgetThePassword,
            'allowsEmailVerification' => $allowsEmailVerification
        ];
    }


    public function registerUser(array $data)
    {
        return DB::transaction(function () use ($data) {

            $workflow = $this->getWorkflowType();
            $status = $this->determineStatusByWorkflow($workflow);
            $fullName = $this->generateFullName($data);

            $user = $this->createNewUserRecord($data, $fullName, $status);

            $this->createUserDetails($user, $data);

            $workflowResponse = $this->handleWorkflowActions($user, $workflow);

            return [
                'user' => $user,
                'workflow' => $workflowResponse,
            ];
        });
    }

    private function getWorkflowType(): string
    {
        return UserSetting::first()?->features['approval_workflow'] ?? 'immediate';
    }


    private function determineStatusByWorkflow(string $workflow): int
    {
        return match ($workflow) {
            'immediate' => userStatausEnum::Active->value,
            'admin_approval' => userStatausEnum::confirmationPending->value,
            'email_verification' => userStatausEnum::Pending->value,
            default => userStatausEnum::Inactive->value,
        };
    }


    private function generateFullName(array $data): string
    {
        return collect([
            $data['first_name'] ?? '',
            $data['middle_name'] ?? null,
            $data['last_name'] ?? ''
        ])->filter()->implode(' ');
    }


    private function createNewUserRecord(array $data, string $fullName, int $status)
    {
        $user = $this->userService->createRecord([
            'full_name' => $fullName,
            'name' => $data['name'],
            'password' => $data['password'],
            'email' => $data['email'] ?? null,
            'is_system_created' => false,
            'status' => $status,
            'role_id' => config('lmsfrontend.default_role_id'),
        ]);

        if (!$user) {
            throw new Exception("Failed to create base user record.");
        }

        return $user;
    }

    private function createUserDetails($user, array $data): void
    {
        $user->detail()->create([
            'first_name' => $data['first_name'] ?? '',
            'middle_name' => $data['middle_name'] ?? null,
            'last_name' => $data['last_name'] ?? '',
            'gender' => $data['gender'] ?? null,
            'phone_number' => $data['phone_number'] ?? null,
            'age_group' => $data['age_group'] ?? null,
            'organization_name' => $data['organization_name'] ?? null,
            'province_id' => $data['province_id'] ?? null,
            'district_id' => $data['district_id'] ?? null,
            'municipality_id' => $data['municipality_id'] ?? null,
            'ward' => $data['ward'] ?? null,
            'tole' => $data['tole'] ?? null,
        ]);
    }

    protected function handleWorkflowActions($user, string $workflow): array
    {
        return match ($workflow) {

            'email_verification' => $this->handleEmailVerification($user),

            'immediate' => [
                'status' => 'success',
                'message' => 'Registration successful. You are now logged in.',
            ],

            'admin_approval' => [
                'status' => 'success',
                'message' => 'Your account is sent for admin approval. You can login after approval.',
            ],

            default => [
                'status' => 'success',
                'message' => 'Registration completed.',
            ],
        };
    }

    private function handleEmailVerification($user): array
    {
        Varification::sendEmailVerificationLink($user->email);

        return [
            'status' => 'success',
            'message' => 'Verification email sent. Please check your inbox and verify your account.',
        ];
    }


}
