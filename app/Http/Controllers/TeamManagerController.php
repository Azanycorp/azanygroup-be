<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\TeamManagerService;
use App\Http\Requests\NewMemberRequest;
use App\Http\Requests\UpdateMemberRequest;

class TeamManagerController extends Controller
{
    public function __construct(
        private readonly TeamManagerService $teamManagerService
    ) {
    }

    public function allTeams(Request $request): JsonResponse
    {
        return $this->teamManagerService->allTeams($request);
    }

    public function getTeamDetails(int $id): JsonResponse
    {
        return $this->teamManagerService->getTeamDetails($id);
    }

    public function updateTeam(UpdateMemberRequest $request, int $id): JsonResponse
    {
        return $this->teamManagerService->updateTeam($request, $id);
    }

    public function addTeam(NewMemberRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        return $this->teamManagerService->addTeam($request, $user);
    }

    public function deleteTeam(int $id): JsonResponse
    {
        return $this->teamManagerService->deleteTeam($id);
    }

}
