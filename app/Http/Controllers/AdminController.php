<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddNoteRequest;
use App\Http\Requests\FaqRequest;
use App\Http\Requests\MediaRequest;
use App\Http\Requests\NewPageRequest;
use App\Http\Requests\NewSolutionRequest;
use App\Http\Requests\OurServiceRequest;
use App\Http\Requests\UpdateFaqRequest;
use App\Http\Requests\UpdateInboxRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Requests\UpdateOurServiceRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Http\Requests\UpdateSolutionRequest;
use App\Models\User;
use App\Services\AdminService;
use App\Services\MediaManagerService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(
        private readonly AdminService $adminService,
        private readonly MediaManagerService $mediaManagerService
    ) {}

    public function searchInbox(Request $request): JsonResponse
    {
        return $this->adminService->searchInbox($request);
    }

    public function dashboard(): JsonResponse
    {
        return $this->adminService->dashboard();
    }

    public function inboxMessages(Request $request): JsonResponse
    {
        return $this->adminService->inboxMessages($request);
    }

    public function deleteInboxMessage(int $id): JsonResponse
    {
        return $this->adminService->deleteInboxMessage($id);
    }

    public function getInboxMessage(int $id): JsonResponse
    {
        return $this->adminService->getInboxMessage($id);
    }

    public function updateInboxMessage(UpdateInboxRequest $request, int $id): JsonResponse
    {
        return $this->adminService->updateInboxMessage($request, $id);
    }

    public function addNote(AddNoteRequest $request, int $id): JsonResponse
    {
        return $this->adminService->addNote($request, $id);
    }

    // Faq Section
    public function allFaq(Request $request): JsonResponse
    {
        return $this->adminService->allFaq($request);
    }

    public function getFaq(int $id): JsonResponse
    {
        return $this->adminService->getFaq($id);
    }

    public function updateFaq(UpdateFaqRequest $request, int $id): JsonResponse
    {
        return $this->adminService->updateFaq($request, $id);
    }

    public function addFaq(FaqRequest $request): JsonResponse
    {
        return $this->adminService->addFaq($request);
    }

    public function deleteFaq(int $id): JsonResponse
    {
        return $this->adminService->deleteFaq($id);
    }

    // Our service section
    public function allServices(Request $request): JsonResponse
    {
        return $this->adminService->allServices($request);
    }

    public function getServiceDetails(int $id): JsonResponse
    {
        return $this->adminService->getServiceDetails($id);
    }

    public function updateService(UpdateOurServiceRequest $request, int $id): JsonResponse
    {
        return $this->adminService->updateService($request, $id);
    }

    public function addNewService(OurServiceRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        return $this->adminService->addNewService($request, $user);
    }

    public function deleteService(int $id): JsonResponse
    {
        return $this->adminService->deleteService($id);
    }

    // Our Solution section
    public function allSolutions(Request $request): JsonResponse
    {
        return $this->adminService->allSolutions($request);
    }

    public function getSolutionDetails(int $id): JsonResponse
    {
        return $this->adminService->getSolutionDetails($id);
    }

    public function updateSolution(UpdateSolutionRequest $request, int $id): JsonResponse
    {
        return $this->adminService->updateSolution($request, $id);
    }

    public function addNewSolution(NewSolutionRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        return $this->adminService->addNewSolution($request, $user);
    }

    public function deleteSolution(int $id): JsonResponse
    {
        return $this->adminService->deleteSolution($id);
    }

    // Site Pages section
    public function allPages(Request $request): JsonResponse
    {
        return $this->adminService->allPages($request);
    }

    public function getPageDetails(int $id): JsonResponse
    {
        return $this->adminService->getPageDetails($id);
    }

    public function updatePage(UpdatePageRequest $request, int $id): JsonResponse
    {
        return $this->adminService->updatePage($request, $id);
    }

    public function addNewPage(NewPageRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        return $this->adminService->addNewPage($request, $user);
    }

    public function deletepage(int $id): JsonResponse
    {
        return $this->adminService->deletepage($id);
    }

    // Media Section
    public function allPhotos(Request $request): JsonResponse
    {
        return $this->mediaManagerService->allPhotos($request);
    }

    public function getPhotoDetails(int $id): JsonResponse
    {
        return $this->mediaManagerService->getPhotoDetails($id);
    }

    public function updatePhoto(UpdateMediaRequest $request, int $id): JsonResponse
    {
        return $this->mediaManagerService->updatePhoto($request, $id);
    }

    public function addNewPhoto(MediaRequest $request, #[CurrentUser()] User $user): JsonResponse
    {
        return $this->mediaManagerService->addNewPhoto($request, $user);
    }

    public function deletePhoto(int $id): JsonResponse
    {
        return $this->mediaManagerService->deletePhoto($id);
    }
}
