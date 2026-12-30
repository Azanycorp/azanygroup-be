<?php

namespace App\Services;

use App\Http\Requests\NewBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use App\Models\MediaRoom;
use App\Models\User;
use App\Traits\CreateActivityLog;
use App\Traits\HttpResponses;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogManagerService
{
    use CreateActivityLog, HttpResponses;

    public function allBlogs(Request $request): JsonResponse
    {
        $total = Blog::query()->count();
        $published = Blog::query()->where('is_published', true)->count();
        $draft = Blog::query()->where('is_published', false)->count();

        $query = Blog::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', $search)
                        ->orWhere('category', 'like', $search);
                });
            })->when(
                $request->filled('status') && $request->input('status') !== 'all',
                function ($q) use ($request) {
                    $q->where('is_published', $request->input('status'));
                }
            );

        $blogs = $query->latest()->paginate($request->input('per_page', 10));
        $data = [
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'blogs' => $this->paginatedResponse(BlogResource::collection($blogs), 'Blogs'),
        ];

        return $this->successResponse($data, 'Blog posts retrieved successfully.');
    }

    public function getBlogDetails(int $id): JsonResponse
    {
        $blog = Blog::query()->where('id', $id)->first();
        if (! $blog) {
            return $this->errorResponse(null, 'Blog post not found.', 404);
        }

        return $this->successResponse(new BlogResource($blog), 'Blog details retrieved successfully.');
    }

    public function addNewBlog(NewBlogRequest $request, #[CurrentUser()] User $user): JsonResponse
    {

        Blog::query()->create([
            'title' => $request->title,
            'short_description' => $request->title,
            'author' => $user->name,
            'slug' => $request->slug,
            'content' => $request->title,
            'tags' => $request->title,
            'meta_title' => $request->title,
            'meta_description' => $request->title,
            'cover_image' => $request->title,
            'social_image' => $request->title,
            'category' => $request->title,
        ]);
        $this->createLog($user, 'Added new blog post with ID: '.Blog::query()->latest()->first()->id);

        return $this->successResponse(null, 'Blog post added successfully.');
    }

    public function updateBlog(UpdateBlogRequest $request, int $id): JsonResponse
    {
        $blog = Blog::query()->where('id', $id)->first();
        if (! $blog) {
            return $this->errorResponse(null, 'Blog post not found.', 404);
        }

        $social_image = $request->social_image_id
            ? MediaRoom::query()->where('id', $request->social_image_id)->first()?->file_path : $blog->social_image;

        $cover_image = $request->cover_image_id
            ? MediaRoom::query()->where('id', $request->cover_image_id)->first()?->file_path : $blog->cover_image;

        $blog->update([
            'title' => $request->title ?? $blog->title,
            'meta_title' => $request->meta_title ?? $blog->meta_title,
            'meta_description' => $request->meta_description ?? $blog->meta_description,
            'tags' => $request->tags ?? $blog->tags,
            'social_image' => $social_image,
            'cover_image' => $cover_image,
            'published_date' => $request->is_published ? now() : null,
            'reading_time' => $request->reading_time,
            'featured_status' => $request->featured_status,
            'short_description' => $request->short_description ?? $blog->short_description,
            'long_description' => $request->long_description ?? $blog->long_description,
            'category' => $request->category ?? $blog->category,
            'is_published' => $request->is_published ?? $blog->is_published,
        ]);

        $this->createLog(auth()->user(), "Updated blog post with ID: $id");

        return $this->successResponse(null, 'Blog post details updated successfully.');
    }

    public function deleteBlog(int $id): JsonResponse
    {
        $blog = Blog::query()->where('id', $id)->first();
        if (! $blog) {
            return $this->errorResponse(null, 'Blog post not found.', 404);
        }

        $this->createLog(auth()->user(), "Deleted blog post with ID: $id");

        $blog->delete();

        return $this->successResponse(null, 'Blog post deleted successfully.');
    }
}
