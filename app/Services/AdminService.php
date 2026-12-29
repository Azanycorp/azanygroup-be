<?php

namespace App\Services;

use App\Enum\InboxCategory;
use App\Enum\InboxStatus;
use App\Http\Requests\AddNoteRequest;
use App\Http\Requests\FaqRequest;
use App\Http\Requests\NewPageRequest;
use App\Http\Requests\NewSolutionRequest;
use App\Http\Requests\OurServiceRequest;
use App\Http\Requests\UpdateInboxRequest;
use App\Http\Requests\UpdateOurServiceRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Http\Requests\UpdateSolutionRequest;
use App\Http\Resources\ActivityLogResource;
use App\Http\Resources\BlogResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\InboxResource;
use App\Http\Resources\OurServiceResource;
use App\Http\Resources\SitePageResource;
use App\Http\Resources\SolutionResource;
use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\Career;
use App\Models\Faq;
use App\Models\Inbox;
use App\Models\MediaRoom;
use App\Models\NewsLetter;
use App\Models\OurService;
use App\Models\SitePage;
use App\Models\Solution;
use App\Models\User;
use App\Traits\CreateActivityLog;
use App\Traits\HttpResponses;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateFaqRequest;

class AdminService
{
    use CreateActivityLog, HttpResponses;

    public function searchInbox(Request $request): JsonResponse
    {
        $messages = Inbox::query()->when($request->search, function ($q) use ($request) {
            $search = "%{$request->search}%";
            $q->where('name', 'like', $search);
            $q->orWhere('email', 'like', $search);
        })->get();

        $search = InboxResource::collection($messages);

        return $this->successResponse($search, 'Searches found');
    }

    public function dashboard(): JsonResponse
    {
        $messages = Inbox::query()->where('status', InboxStatus::NEW->value)->count();
        $publishedBlogs = Blog::query()->where('is_published', true)->count();
        $unpublishedBlogs = Blog::query()->where('is_published', false)->count();

        $publishedCareers = Career::query()->where('is_published', true)->count();
        $unpublishedCareers = Career::query()->where('is_published', false)->count();

        $activities = ActivityLogResource::Collection(ActivityLog::query()->latest()->take(10)->get());

        $recentBlogs = BlogResource::Collection(Blog::query()->where('is_published', false)->latest()->take(10)->get());

        $data = [
            'new_messages' => $messages,
            'recent_blogs' => $recentBlogs,
            'published' => $publishedBlogs + $publishedCareers,
            'unpublished' => $unpublishedBlogs + $unpublishedCareers,
            'recent_activities' => $activities,
        ];

        return $this->successResponse($data, 'Dashboard data retrieved successfully.');
    }

    public function inboxMessages(Request $request): JsonResponse
    {
        $counts = Inbox::query()->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');
        $newsLetters = NewsLetter::query()->count();

        $query = Inbox::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('category', 'like', $search);
                });
            })
            ->when(
                $request->filled('status') && $request->input('status') !== 'all',
                function ($q) use ($request) {
                    $q->where('status', $request->input('status'));
                }
            )
            ->when(
                $request->filled('category') && $request->input('category') !== 'all',
                function ($q) use ($request) {
                    $q->where('category', $request->input('category'));
                }
            );

        $inbox = $query->latest()->paginate($request->input('per_page', 10));

        $data = [
            'all_forms' => $counts->sum(),
            'news_letters' => $newsLetters,
            'applications' => $counts->get(InboxCategory::APPLICATION->value, 0),
            'inquiries' => $counts->get(InboxCategory::INQUIRY->value, 0),
            'contact_us' => $counts->get(InboxCategory::CONTACT_US->value, 0),
            'inbox' => $this->paginatedResponse(InboxResource::collection($inbox),'meesages'),
        ];

        return $this->successResponse($data, 'Inbox messages retrieved successfully.');
    }

    public function getInboxMessage(int $id): JsonResponse
    {
        $inbox = Inbox::with('notes')->where('id', $id)->first();
        if (! $inbox) {
            return $this->errorResponse(null, 'Inbox message not found.', 404);
        }

        return $this->successResponse(new InboxResource($inbox), 'Inbox message retrieved successfully.');
    }

    public function deleteInboxMessage(int $id): JsonResponse
    {
        $inbox = Inbox::query()->where('id', $id)->firstOrFail();       
        $inbox->delete();
        return $this->successResponse(null,'Inbox message deleted successfully.');
    }

    public function updateInboxMessage(UpdateInboxRequest $request, int $id): JsonResponse
    {
        $inbox = Inbox::query()->where('id', $id)->first();
        if (! $inbox) {
            return $this->errorResponse(null, 'Inbox message not found.', 404);
        }
        $inbox->update(['status' => $request->status]);
        $this->createLog(auth()->user(), "Updated inbox message with ID: $id to status 'read'");

        return $this->successResponse(null, 'Inbox message updated successfully.');
    }

    public function addNote(AddNoteRequest $request, int $id): JsonResponse
    {
        $inbox = Inbox::query()->where('id', $id)->first();

        if (! $inbox) {
            return $this->errorResponse(null, 'Inbox message not found.', 404);
        }

        $inbox->notes()->create(['note' => $request->note]);
        $this->createLog(auth()->user(), "Added note to inbox message with ID: $id");

        return $this->successResponse(null, 'Note added successfully.');
    }

    // Faq section
    public function allFaq(Request $request): JsonResponse
    {
         $total = Faq::query()->count();
        $published = Faq::query()->where('is_published', true)->count();
        $draft = Faq::query()->where('is_published', false)->count();

        $query = Faq::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('question', 'like', $search)
                        ->orWhere('answer', 'like', $search)
                        ->orWhere('section', 'like', $search);
                });
            })->when(
                $request->filled('section') && $request->input('section') !== 'all',
                function ($q) use ($request) {
                    $q->where('section', $request->input('section'));
                }
            );

        $faqs = $query->latest()->paginate($request->input('per_page', 10));
        $data = [
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'faqs' => $this->paginatedResponse(FaqResource::collection($faqs),'faqs'),
        ];

        return $this->successResponse($data,'Faq items retrieved successfully.');
    }

    public function getFaq(int $id): JsonResponse
    {
        $faq = Faq::query()->where('id', $id)->first();
        if (! $faq) {
            return $this->errorResponse(null, 'Faq item not found.', 404);
        }

        return $this->successResponse(new FaqResource($faq), 'Faq item retrieved successfully.');
    }

    public function updateFaq(UpdateFaqRequest $request, int $id): JsonResponse
    {
        $faq = Faq::query()->where('id', $id)->firstOrFail();
       
        $faq->update([
            'question' => $request->question,
            'answer' => $request->answer,
            'section' => $request->section,
            'is_published' => $request->is_published,
            'published_date' => $request->is_published ? now() : null,
        ]);
        $this->createLog(auth()->user(), "Updated faq item with ID: $id");

        return $this->successResponse(null, 'Faq item updated successfully.');
    }

    public function addFaq(FaqRequest $request): JsonResponse
    {
        Faq::query()->create([
            'question' => $request->question,
            'answer' => $request->answer,
            'section' => $request->section,
        ])->first();

        $this->createLog(auth()->user(), 'Added faq item');

        return $this->successResponse(null, 'Faq item added successfully.');
    }

    public function deleteFaq(int $id): JsonResponse
    {
        $faq = Faq::query()->where('id', $id)->first();
        if (! $faq) {
            return $this->errorResponse(null, 'Faq item not found.', 404);
        }
        $faq->delete();
        $this->createLog(auth()->user(), "Deleted faq item with ID: $id");

        return $this->successResponse(null, 'Faq item deleted successfully.');
    }

    // Our services section
    public function allServices(Request $request): JsonResponse
    {
        $total = OurService::query()->count();
        $published = OurService::query()->where('is_published', true)->count();
        $draft = OurService::query()->where('is_published', false)->count();

        $query = OurService::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', $search);
                });
            })
            ->when(
                $request->filled('status') && $request->input('status') !== 'all',
                function ($q) use ($request) {
                    $q->where('is_published', $request->input('status'));
                }
            );

        $services = $query->latest()->paginate($request->input('per_page', 10));

        $data = [
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'services' => $this->paginatedResponse(OurServiceResource::collection($services),'our services'),
        ];

        return $this->successResponse($data, 'Services retrieved successfully.');
    }

    public function getServiceDetails(int $id): JsonResponse
    {
        $data = OurService::query()->where('id', $id)->first();
        if (! $data) {
            return $this->errorResponse(null, 'Service record not found.', 404);
        }

        return $this->successResponse(new OurServiceResource($data), 'Service record details retrieved successfully.');
    }

    public function addNewService(OurServiceRequest $request, #[CurrentUser()] User $user): JsonResponse
    {

        OurService::query()->create([
            'title' => $request->title,
            'slug' => $request->slug,
        ]);

        $this->createLog($user, 'Added new service record with ID: '.OurService::query()->latest()->first()->id);

        return $this->successResponse(null, 'Service record added successfully.');
    }

    public function updateService(UpdateOurServiceRequest $request, int $id): JsonResponse
    {
        $data = OurService::query()->where('id', $id)->first();
        if (! $data) {
            return $this->errorResponse(null, 'Service record not found.', 404);
        }

        $social_image = $request->social_image_id
            ? MediaRoom::query()->where('id', $request->social_image_id)->first()?->file_path : $data->social_image;

        $hero_image = $request->hero_image_id
            ? MediaRoom::query()->where('id', $request->hero_image_id)->first()?->file_path : $data->hero_image;

        $data->update([
            'title' => $request->title ?? $data->title,
            'meta_title' => $request->meta_title ?? $data->meta_title,
            'meta_description' => $request->meta_description ?? $data->meta_description,
            'features' => $request->features ?? $data->features,
            'social_image' => $social_image,
            'hero_image' => $hero_image,
            'description' => $request->description ?? $data->description,
            'intro' => $request->intro ?? $data->intro,
            'visibility' => $request->visibility ?? $data->visibility,
            'highlighted_word' => $request->highlighted_word ?? $data->highlighted_word,
            'eye_brow' => $request->eye_brow ?? $data->eye_brow,
            'accent_colour' => $request->accent_colour ?? $data->accent_colour,
            'icon' => $request->icon ?? $data->icon,
            'headline' => $request->headline ?? $data->headline,
            'heading' => $request->heading ?? $data->heading,
            'button_label' => $request->button_label ?? $data->button_label,
            'button_link' => $request->button_link ?? $data->button_link,
            'is_published' => $request->is_published ?? $data->is_published,
        ]);

        $this->createLog(auth()->user(), "Updated Service record with ID: $id");

        return $this->successResponse(null, 'Our Service details updated successfully.');
    }

    public function deleteService(int $id): JsonResponse
    {
        $data = OurService::query()->where('id', $id)->first();
        if (! $data) {
            return $this->errorResponse(null, 'service record not found.', 404);
        }

        $this->createLog(auth()->user(), "Deleted service record with ID: $id");

        $data->delete();

        return $this->successResponse(null, 'Record deleted successfully.');
    }

    // Our Solution section
    public function allSolutions(Request $request): JsonResponse
    {
        $total = Solution::query()->count();
        $published = Solution::query()->where('is_published', true)->count();
        $draft = Solution::query()->where('is_published', false)->count();

        $query = Solution::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', $search);
                });
            })
            ->when(
                $request->filled('status') && $request->input('status') !== 'all',
                function ($q) use ($request) {
                    $q->where('is_published', $request->input('status'));
                }
            );

        $solutions = $query->latest()->paginate($request->input('per_page', 10));

        $data = [
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'solutions' => $this->paginatedResponse(SolutionResource::collection($solutions),'Solutions'),
        ];

        return $this->successResponse($data, 'Solutions retrieved successfully.');
    }

    public function getSolutionDetails(int $id): JsonResponse
    {
        $data = Solution::query()->where('id', $id)->first();
        if (! $data) {
            return $this->errorResponse(null, 'Solution record not found.', 404);
        }

        return $this->successResponse(new SolutionResource($data), 'Solution record details retrieved successfully.');
    }

    public function addNewSolution(NewSolutionRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        Solution::query()->create([
            'title' => $request->title,
            'slug' => $request->slug,
        ]);

        $this->createLog($user, 'Added new Solution record with ID: '.Solution::query()->latest()->first()->id);

        return $this->successResponse(null, 'Solution record added successfully.');
    }

    public function updateSolution(UpdateSolutionRequest $request, int $id): JsonResponse
    {
        $solution = Solution::query()->where('id', $id)->first();
        if (! $solution) {
            return $this->errorResponse(null, 'Solution record not found.', 404);
        }

        $social_image = $request->social_image_id
            ? MediaRoom::query()->where('id', $request->social_image_id)->first()?->file_path : $solution->social_image;

        $hero_image = $request->hero_image_id
            ? MediaRoom::query()->where('id', $request->hero_image_id)->first()?->file_path : $solution->hero_image;

        $logo = $request->logo_id
            ? MediaRoom::query()->where('id', $request->logo_id)->first()?->file_path : $solution->logo;

        $solution->update([
            'title' => $request->title ?? $solution->title,
            'meta_title' => $request->meta_title ?? $solution->meta_title,
            'meta_description' => $request->meta_description ?? $solution->meta_description,
            'tags' => $request->tags ?? $solution->tags,
            'social_image' => $social_image,
            'logo' => $logo,
            'hero_image' => $hero_image,
            'description' => $request->description ?? $solution->description,
            'intro' => $request->intro ?? $solution->intro,
            'visibility' => $request->visibility ?? $solution->visibility,
            'highlighted_word' => $request->highlighted_word ?? $solution->highlighted_word,
            'eye_brow' => $request->eye_brow ?? $solution->eye_brow,
            'category' => $request->category ?? $solution->category,
            'tag_line' => $request->tag_line ?? $solution->tag_line,
            'headline' => $request->headline ?? $solution->headline,
            'heading' => $request->heading ?? $solution->heading,
            'button_label' => $request->button_label ?? $solution->button_label,
            'button_link' => $request->button_link ?? $solution->button_link,
            'web_link' => $request->web_link ?? $solution->web_link,
            'brand_colour' => $request->brand_colour ?? $solution->brand_colour,
            'is_published' => $request->is_published ?? $solution->is_published,
        ]);

        $this->createLog(auth()->user(), "Updated Solution record with ID: $id");

        return $this->successResponse(null, 'Our Solution details updated successfully.');
    }

    public function deleteSolution(int $id): JsonResponse
    {
        $solution = Solution::query()->where('id', $id)->first();
        if (! $solution) {
            return $this->errorResponse(null, 'Solution record not found.', 404);
        }

        $this->createLog(auth()->user(), "Deleted service record with ID: $id");

        $solution->delete();

        return $this->successResponse(null, 'Record deleted successfully.');
    }

    // Site Pages section
    public function allPages(Request $request): JsonResponse
    {
        $total = SitePage::query()->count();
        $published = SitePage::query()->where('is_published', true)->count();
        $draft = SitePage::query()->where('is_published', false)->count();

        $query = SitePage::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = "%{$request->search}%";
                $q->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', $search);
                });
            })
            ->when(
                $request->filled('status') && $request->input('status') !== 'all',
                function ($q) use ($request) {
                    $q->where('is_published', $request->input('status'));
                }
            );

        $pages = $query->latest()->paginate($request->input('per_page', 10));          
        $data = [
            'total' => $total,
            'published' => $published,
            'draft' => $draft,
            'pages' => $this->paginatedResponse(SitePageResource::collection($pages),'Pages collection'),
        ];

        return $this->successResponse($data, 'Pages retrieved successfully.');
    }

    public function getPageDetails(int $id): JsonResponse
    {
        $page = SitePage::query()->where('id', $id)->first();
        if (! $page) {
            return $this->errorResponse(null, 'Page record not found.', 404);
        }

        return $this->successResponse(new SitePageResource($page), 'Page record details retrieved successfully.');
    }

    public function addNewPage(NewPageRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        SitePage::query()->create([
            'title' => $request->title,
            'category' => $request->category,
            'slug' => $request->slug,
        ]);

        $this->createLog($user, 'Added new Page record with ID: '.SitePage::query()->latest()->first()->id);

        return $this->successResponse(null, 'Page record added successfully.');
    }

    public function updatePage(UpdatePageRequest $request, int $id): JsonResponse
    {
        $page = SitePage::query()->where('id', $id)->first();
        if (! $page) {
            return $this->errorResponse(null, 'Page record not found.', 404);
        }

        $social_image = $request->social_image_id
            ? MediaRoom::query()->where('id', $request->social_image_id)->first()?->file_path : $page->social_image;

        $hero_image = $request->hero_image_id
            ? MediaRoom::query()->where('id', $request->hero_image_id)->first()?->file_path : $page->hero_image;

        $page->update([
            'title' => $request->title ?? $page->title,
            'meta_title' => $request->meta_title ?? $page->meta_title,
            'meta_description' => $request->meta_description ?? $page->meta_description,
            'tags' => $request->tags ?? $page->tags,
            'social_image' => $social_image,
            'hero_image' => $hero_image,
            'body' => $request->body ?? $page->body,
            'intro' => $request->intro ?? $page->intro,
            'highlighted_word' => $request->highlighted_word ?? $page->highlighted_word,
            'eye_brow' => $request->eye_brow ?? $page->eye_brow,
            'category' => $request->category ?? $page->category,
            'headline' => $request->headline ?? $page->headline,
            'is_published' => $request->is_published ?? $page->is_published,
        ]);

        $this->createLog(auth()->user(), "Updated Page record with ID: $id");

        return $this->successResponse(null, 'Page details updated successfully.');
    }

    public function deletePage(int $id): JsonResponse
    {
        $page = SitePage::query()->where('id', $id)->first();
        if (! $page) {
            return $this->errorResponse(null, 'Page record not found.', 404);
        }

        $this->createLog(auth()->user(), "Deleted Page record with ID: $id");

        $page->delete();

        return $this->successResponse(null, 'Record deleted successfully.');
    }
}
