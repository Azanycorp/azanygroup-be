<?php

namespace App\Services;

use App\Http\Requests\MediaRequest;
use App\Http\Resources\MediaRoomResource;
use App\Models\MediaRoom;
use App\Models\User;
use App\Traits\CreateActivityLog;
use App\Traits\HttpResponses;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateMediaRequest;

class MediaManagerService
{
    use CreateActivityLog, HttpResponses;

    public function allPhotos(Request $request): JsonResponse
    {
        $query = MediaRoom::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', $search)
                        ->orWhere('category', 'like', $search);
                });
            });

        $inbox = $query->latest()->paginate($request->input('per_page', 10));

        return $this->paginatedResponse(MediaRoomResource::collection($inbox), 'Photos retrieved successfully.');
    }

    public function getPhotoDetails(int $id): JsonResponse
    {
        $media = MediaRoom::query()->where('id', $id)->first();
        if (! $media) {
            return $this->errorResponse(null, 'Photo not found.', 404);
        }

        return $this->successResponse(new MediaRoomResource($media), 'Photo details retrieved successfully.');
    }

    public function addNewPhoto(MediaRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        $filePath = $request->hasFile('photo') ? upload_image($request->file('photo'), ucfirst($request->category)) : null;

        MediaRoom::query()->create([
            'file_path' => $filePath,
            'category' => $request->category,
        ]);
        $this->createLog($user, 'Added new photo with ID: '.MediaRoom::query()->latest()->first()->id);

        return $this->successResponse(null, 'Photo added successfully.');
    }

    public function updatePhoto(UpdateMediaRequest $request, int $id): JsonResponse
    {
        $media = MediaRoom::query()->where('id', $id)->first();
        if (! $media) {
            return $this->errorResponse(null, 'Photo not found.', 404);
        }
        $filePath = $request->hasFile('photo') ? upload_image($request->file('photo'), ucfirst($request->category)) : $media->file_path;

        $media->update([
            'title' => $request->title ?? $media->title,
            'category' => $request->category ?? $media->category,
            'caption' => $request->caption ?? $media->caption,
            'file_path' => $filePath,
        ]);

        $this->createLog(auth()->user(), "Updated photo with ID: $id");

        return $this->successResponse(null, 'Photo details updated successfully.');
    }

    public function deletePhoto(int $id): JsonResponse
    {
        $media = MediaRoom::query()->where('id', $id)->first();
        if (! $media) {
            return $this->errorResponse(null, 'Photo not found.', 404);
        }

        $this->createLog(auth()->user(), "Deleted photo with ID: $id");

        $media->delete();

        return $this->successResponse(null, 'Photo deleted successfully.');
    }
}
