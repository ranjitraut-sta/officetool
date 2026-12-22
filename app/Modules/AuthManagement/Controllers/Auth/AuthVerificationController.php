<?php

namespace App\Modules\AuthManagement\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Modules\UserManagement\Enums\userStatausEnum;
use App\Modules\UserManagement\Models\User;
use Illuminate\Http\Request;

class AuthVerificationController extends Controller
{
    public function verifyEmail($id, Request $request)
    {
        if (!$request->hasValidSignature()) {
            abort(403, 'Invalid or expired link');
        }

        $user = User::findOrFail($id);

        $user->update([
            'email_verified_at' => now(),
            'status' => userStatausEnum::Active->value,
        ]);
        return redirect()
            ->route('user.login.index')
            ->with([
                'success' => 'Email verified successfully.',
                'name' => $user->name,
            ]);
    }

}
