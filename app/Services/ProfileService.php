<?php

namespace App\Services;

use App\Http\Requests\ProfileRequest;
use App\Http\Requests\UserResetPassRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\HttpResponses;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class ProfileService
{
    use HttpResponses;

    public function profile(#[CurrentUser] User $user): JsonResponse
    {
        return $this->successResponse(new UserResource($user), 'Profile retrieved successfully.');
    }

    public function updateProfile(ProfileRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return $this->successResponse(null, 'Profile Updated successfully.');
    }

    public function changePassword(UserResetPassRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        if (! Hash::check($request->old_password, $user->password)) {
            return $this->errorResponse(null, 'Old password does not match.', 400);
        }

        $user->update([
            'password' => bcrypt($request->password),
        ]);

        return $this->successResponse(null, 'Password Updated successfully!');
    }

    public function logout(#[CurrentUser] User $user): JsonResponse
    {
        $user->currentAccessToken()->delete();

        return $this->successResponse(
            null,
            'Logged out successfully.'
        );
    }
}
