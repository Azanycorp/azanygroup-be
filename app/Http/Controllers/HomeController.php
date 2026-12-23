<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactUsRequest;
use App\Http\Requests\InquiryRequest;
use App\Http\Requests\JobApplicationRequest;
use App\Http\Requests\NewsletterRequest;
use App\Http\Requests\OpenApplicationRequest;
use App\Services\HomeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        private readonly HomeService $homeService
    ) {}

    public function migrate(): JsonResponse
    {
        return $this->homeService->migrate();
    }

    public function addContactMessage(ContactUsRequest $request): JsonResponse
    {
        return $this->homeService->addContactMessage($request);
    }

    public function storeInquiryMessage(InquiryRequest $request): JsonResponse
    {
        return $this->homeService->storeInquiryMessage($request);
    }

    public function storeJobApplication(JobApplicationRequest $request): JsonResponse
    {
        return $this->homeService->storeJobApplication($request);
    }

    public function storeOpenApplication(OpenApplicationRequest $request): JsonResponse
    {
        return $this->homeService->storeOpenApplication($request);
    }

    public function storeNewsletterSubscription(NewsletterRequest $request): JsonResponse
    {
        return $this->homeService->storeNewsletterSubscription($request);
    }

    public function allFaq(Request $request): JsonResponse
    {
        return $this->homeService->allFaq($request);
    }

    public function allBlogs(): JsonResponse
    {
        return $this->homeService->allBlogs();
    }

    public function blogDetails(string $slug): JsonResponse
    {
        return $this->homeService->blogDetails($slug);
    }

    public function allServices(): JsonResponse
    {
        return $this->homeService->allServices();
    }

    public function serviceDetails(string $slug): JsonResponse
    {
        return $this->homeService->serviceDetails($slug);
    }

    public function allSolutions(): JsonResponse
    {
        return $this->homeService->allSolutions();
    }

    public function solutionDetails(string $slug): JsonResponse
    {
        return $this->homeService->solutionDetails($slug);
    }

    public function allPages(): JsonResponse
    {
        return $this->homeService->allPages();
    }

    public function pageDetails(string $category): JsonResponse
    {
        return $this->homeService->pageDetails($category);
    }
    public function allTeams(): JsonResponse
    {
        return $this->homeService->allTeams();
    }

    public function teamDetails(int $id): JsonResponse
    {
        return $this->homeService->teamDetails($id);
    }
}
