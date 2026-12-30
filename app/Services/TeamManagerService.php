<?php

namespace App\Services;

use App\Http\Requests\NewMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Http\Resources\TeamResource;
use App\Models\MediaRoom;
use App\Models\Team;
use App\Models\User;
use App\Traits\CreateActivityLog;
use App\Traits\HttpResponses;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamManagerService
{
    use CreateActivityLog, HttpResponses;

    public function allTeams(Request $request): JsonResponse
    {
        $total = Team::query()->count();
        $published = Team::query()->where('is_published', true)->count();
        $draft = Team::query()->where('is_published', false)->count();

        $query = Team::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', $search);
                });
            })->when(
                $request->filled('status') && $request->input('status') !== 'all',
                function ($q) use ($request) {
                    $q->where('is_published', $request->input('status'));
                }
            );

        $teams = $query->latest()->paginate($request->input('per_page', 10));
        $data = [
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'teams' => $this->paginatedResponse(TeamResource::collection($teams), 'Teams collection'),
        ];

        return $this->successResponse($data, 'Team Members retrieved successfully.');
    }

    public function getTeamDetails(int $id): JsonResponse
    {
        $team = Team::query()->where('id', $id)->first();
        if (! $team) {
            return $this->errorResponse(null, 'Team member not found.', 404);
        }

        return $this->successResponse(new TeamResource($team), 'Details retrieved successfully.');
    }

    public function addTeam(NewMemberRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        Team::query()->create([
            'name' => $request->name,
        ]);

        $this->createLog($user, 'Added new Team member with ID: '.Team::query()->latest()->first()->id);

        return $this->successResponse(null, 'New Member added successfully.');
    }

    public function updateTeam(UpdateMemberRequest $request, int $id): JsonResponse
    {
        $team = Team::query()->where('id', $id)->first();
        if (! $team) {
            return $this->errorResponse(null, 'Team Member not found.', 404);
        }

        $request->validate([
            'email' => 'required|unique:teams,email,'.$id,
        ]);

        $social_image = $request->social_image_id
            ? MediaRoom::query()->where('id', $request->social_image_id)->first()?->file_path : $team->social_image;

        $profile_image = $request->profile_image_id
            ? MediaRoom::query()->where('id', $request->profile_image_id)->first()?->file_path : $team->profile_image;

        $team->update([
            'name' => $request->name ?? $team->name,
            'meta_title' => $request->meta_title ?? $team->meta_title,
            'meta_description' => $request->meta_description ?? $team->meta_description,
            'social_image' => $social_image,
            'profile_image' => $profile_image,
            'role' => $request->role ?? $team->role,
            'bio' => $request->bio ?? $team->bio,
            'position' => $request->position ?? $team->position,
            'email' => $request->email ?? $team->email,
            'social_link' => $request->social_link ?? $team->social_link,
            'is_published' => $request->is_published ?? $team->is_published,
        ]);

        $this->createLog(auth()->user(), "Updated Team record with ID: $id");

        return $this->successResponse(null, 'Details updated successfully.');
    }

    public function deleteTeam(int $id): JsonResponse
    {
        $team = Team::query()->where('id', $id)->first();
        if (! $team) {
            return $this->errorResponse(null, 'Team post not found.', 404);
        }

        $this->createLog(auth()->user(), "Deleted Team Member with ID: $id");

        $team->delete();

        return $this->successResponse(null, 'Member deleted successfully.');
    }
}
