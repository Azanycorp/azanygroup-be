<?php

namespace App\Services;

use App\Enum\InboxCategory;
use App\Http\Requests\ContactUsRequest;
use App\Http\Requests\InquiryRequest;
use App\Http\Requests\JobApplicationRequest;
use App\Http\Requests\NewsletterRequest;
use App\Http\Requests\OpenApplicationRequest;
use App\Http\Resources\BlogResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\OurServiceResource;
use App\Http\Resources\SitePageResource;
use App\Http\Resources\SolutionResource;
use App\Http\Resources\TeamResource;
use App\Models\Blog;
use App\Models\Career;
use App\Models\Faq;
use App\Models\Inbox;
use App\Models\NewsLetter;
use App\Models\OurService;
use App\Models\SitePage;
use App\Models\Solution;
use App\Models\Team;
use App\Traits\HttpResponses;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class HomeService
{
    use HttpResponses;

    public function migrate(): JsonResponse
    {
        Artisan::call('migrate', [
            '--force' => true,
        ]);

        return $this->successResponse(Artisan::output(), 'Migration completed successfully.');
    }

    public function addContactMessage(ContactUsRequest $request): JsonResponse
    {
        if (! $request->is_accepted) {
            return $this->errorResponse(null, 'Kindly accept our terms before proceeding');
        }

        Inbox::query()->create([
            'name' => ucfirst($request->name),
            'phone' => $request->phone,
            'category' => InboxCategory::CONTACT_US->value,
            'email' => $request->email,
            'topic' => $request->subject,
            'company_name' => $request->company_name,
            'message' => $request->message,
        ]);

        return $this->successResponse(null, 'Contact message sent successfully.');
    }

    public function storeInquiryMessage(InquiryRequest $request): JsonResponse
    {
        if (! $request->is_accepted) {
            return $this->errorResponse(null, 'Kindly accept our terms before proceeding');
        }

        Inbox::query()->create([
            'role' => $request->role,
            'name' => ucfirst($request->name),
            'site_url' => $request->site_url,
            'category' => InboxCategory::INQUIRY->value,
            'email' => $request->email,
            'reason' => $request->reason,
            'company_name' => $request->company_name,
            'message' => $request->message,
        ]);

        return $this->successResponse(null, 'Inquiry message sent successfully.');
    }

    public function storeJobApplication(JobApplicationRequest $request): JsonResponse
    {
        if (! $request->is_accepted) {
            return $this->errorResponse(null, 'Kindly accept our terms before proceeding');
        }

        $job = Career::query()->find($request->job_id);
        if (! $job) {
            return $this->errorResponse(null, 'Job not found.', 404);
        }

        /** @var Career $job */
        if (! $job->is_active && $job->closing_date < date('Y-m-d')) {
            return $this->errorResponse(null, 'This Vacancy is no longer available.', 400);
        }

        $resume_url = $request->hasFile('resume') ? upload_image($request->file('resume'), 'resumes') : null;

        Inbox::query()->create([
            'location' => $request->location,
            'name' => Str::title("{$request->first_name} {$request->last_name}"),
            'job_id' => $request->job_id,
            'job_title' => $job->title,
            'social_media_url' => $request->social_media_url,
            'category' => InboxCategory::APPLICATION->value,
            'email' => $request->email,
            'resume_url' => $resume_url,
            'message' => $request->message,
        ]);

        return $this->successResponse(null, 'Job application submitted successfully.');
    }

    public function storeOpenApplication(OpenApplicationRequest $request): JsonResponse
    {
        if (! $request->is_accepted) {
            return $this->errorResponse(null, 'Kindly accept our terms before proceeding');
        }
        $resume_url = $request->hasFile('resume') ? upload_image($request->file('resume'), 'resumes') : null;

        Inbox::query()->create([
            'role' => $request->role,
            'name' => ucfirst($request->name),
            'social_media_url' => $request->social_media_url,
            'category' => InboxCategory::APPLICATION->value,
            'email' => $request->email,
            'resume_url' => $resume_url,
            'message' => $request->message,
        ]);

        return $this->successResponse(null, 'Open application submitted successfully.');
    }

    public function storeNewsletterSubscription(NewsletterRequest $request): JsonResponse
    {
        NewsLetter::query()->updateOrCreate([
            'email' => $request->email,
        ], [
            'email' => $request->email,
        ]);

        return $this->successResponse(null, 'Newsletter Subscribed successfully.');
    }

    public function allFaq(Request $request): JsonResponse
    {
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

        $faq = $query->latest()->paginate(request()->input('per_page', 10));

        return $this->paginatedResponse(FaqResource::collection($faq), 'Faq items retrieved successfully.');
    }

    public function allBlogs(): JsonResponse
    {
        $blogs = Blog::query()->where('is_published', true)->latest()->paginate(request()->input('per_page', 10));

        return $this->paginatedResponse(BlogResource::collection($blogs), 'Blog posts retrieved successfully.');
    }

    public function blogDetails(string $slug): JsonResponse
    {
        $blog = Blog::query()->where('is_published', true)->where('slug', $slug)->firstOrFail();

        return $this->successResponse(new BlogResource($blog), 'Blog details retrieved successfully.');
    }

    public function allServices(): JsonResponse
    {
        $services = OurService::query()->where('is_published', true)->latest()->paginate(request()->input('per_page', 10));

        return $this->paginatedResponse(OurServiceResource::collection($services), 'Services retrieved successfully.');
    }

    public function serviceDetails(string $slug): JsonResponse
    {
        $service = OurService::query()->where('is_published', true)->where('slug', $slug)->firstOrFail();

        return $this->successResponse(new OurServiceResource($service), 'Service details retrieved successfully.');
    }

    public function allSolutions(): JsonResponse
    {
        $solutions = Solution::query()->where('is_published', true)->latest()->paginate(request()->input('per_page', 10));

        return $this->paginatedResponse(SolutionResource::collection($solutions), 'Solutions retrieved successfully.');
    }

    public function solutionDetails(string $slug): JsonResponse
    {
        $solution = Solution::query()->where('is_published', true)->where('slug', $slug)->firstOrFail();

        return $this->successResponse(new SolutionResource($solution), 'Solution details retrieved successfully.');
    }

    public function allPages(): JsonResponse
    {
        $pages = SitePage::query()->where('is_published', true)->latest()->paginate(request()->input('per_page', 10));

        return $this->paginatedResponse(SitePageResource::collection($pages), 'Pages retrieved successfully.');
    }

    public function pageDetails(string $slug): JsonResponse
    {
        $page = SitePage::query()->where('is_published', true)->where('slug', $slug)->firstOrFail();

        return $this->successResponse(new SitePageResource($page), 'Page details retrieved successfully.');
    }

    public function allTeams(): JsonResponse
    {
        $teams = Team::query()->select('id', 'name', 'role', 'position', 'profile_image', 'social_image', 'social_link', 'bio', 'meta_title', 'meta_description', 'is_published')->where('is_published', true)->latest()->paginate(request()->input('per_page', 10));

        return $this->paginatedResponse(TeamResource::collection($teams), 'Team Members retrieved successfully.');
    }

    public function TeamDetails(string|int $id): JsonResponse
    {
        $team = Team::query()->select('id', 'name', 'role', 'position', 'profile_image', 'social_image', 'social_link', 'bio', 'meta_title', 'meta_description', 'is_published')->where('id', $id)->firstOrFail();

        return $this->successResponse(new TeamResource($team), 'Team member details retrieved successfully.');
    }
}
