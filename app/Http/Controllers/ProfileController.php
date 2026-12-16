<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ProfileService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\ProfileRequest;
use App\Http\Requests\UserResetPassRequest;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService
    ) {
    }

    public function profile(#[CurrentUser] User $user): JsonResponse
    {
        return $this->profileService->profile($user);
    }
    public function updateProfile(ProfileRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        return $this->profileService->updateProfile($request, $user);
    }
    public function changePassword(UserResetPassRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        return $this->profileService->changePassword($request, $user);
    }

    public function logout(#[CurrentUser] User $user): JsonResponse
    {
        return $this->profileService->logout($user);
    }
}
