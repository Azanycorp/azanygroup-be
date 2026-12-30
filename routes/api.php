<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CareerBlogManagerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamManagerController;
use Illuminate\Support\Facades\Route;

Route::controller(HomeController::class)->group(function () {
    Route::post('/run-migration', 'migrate');
    Route::post('contact-us', 'addContactMessage');
    Route::post('partner-with-us', 'storeInquiryMessage');
    Route::post('open-application', 'storeOpenApplication');
    Route::post('newsletter', 'storeNewsletterSubscription');
    Route::post('job-application', 'storeJobApplication');

    Route::prefix('blogs')->group(function () {
        Route::get('', 'allBlogs');
        Route::get('/details/{slug}', 'blogDetails');
    });
    Route::prefix('services')->group(function () {
        Route::get('', 'allServices');
        Route::get('/details/{slug}', 'ServiceDetails');
    });
    Route::prefix('pages')->group(function () {
        Route::get('', 'allPages');
        Route::get('/details/{slug}', 'PageDetails');
    });
    Route::prefix('solutions')->group(function () {
        Route::get('', 'allSolutions');
        Route::get('/details/{slug}', 'SolutionDetails');
    });
    Route::prefix('teams')->group(function () {
        Route::get('', 'allTeams');
        Route::get('/details/{id}', 'TeamDetails');
    });
    Route::prefix('faq')->group(function () {
        Route::get('', 'allFaq');
    });
});

Route::prefix('auth')->group(function (): void {
    Route::controller(AccountController::class)->group(function () {
        Route::post('login', 'login');
        Route::post('send', 'verifyUser');
        Route::post('verify', 'verifyCode');
        Route::post('resend-code', 'resendCode');
        Route::post('reset-password', 'changePassword');
    });
});

Route::prefix('admin')->middleware('auth:sanctum')->group(function (): void {
    Route::controller(AdminController::class)->group(function () {
        Route::get('dashboard', 'dashboard');
        Route::get('search', 'searchInbox');
        Route::get('inbox-messages', 'inboxMessages');
        Route::get('inbox-messages/{id}', 'getInboxMessage');
        Route::delete('delete-messages/{id}', 'deleteInboxMessage');
        Route::put('inbox-messages/{id}', 'updateInboxMessage');
        Route::post('inbox-messages/{id}/notes', 'addNote');

        Route::prefix('pages')->group(function () {
            Route::get('', 'allPages');
            Route::post('add', 'addNewPage');
            Route::get('/details/{id}', 'getPageDetails');
            Route::put('/update/{id}', 'updatePage');
            Route::delete('/delete/{id}', 'deletePage');
        });

        Route::prefix('solutions')->group(function () {
            Route::get('', 'allSolutions');
            Route::post('add', 'addNewSolution');
            Route::get('/details/{id}', 'getSolutionDetails');
            Route::put('/update/{id}', 'updateSolution');
            Route::delete('/delete/{id}', 'deleteSolution');
        });

        Route::prefix('services')->group(function () {
            Route::get('', 'allServices');
            Route::post('add', 'addNewService');
            Route::get('/details/{id}', 'getServiceDetails');
            Route::put('/update/{id}', 'updateService');
            Route::delete('/delete/{id}', 'deleteService');
        });

        Route::prefix('faq')->group(function () {
            Route::get('', 'allFaq');
            Route::post('add', 'addFaq');
            Route::get('/details/{id}', 'getFaq');
            Route::put('/update/{id}', 'updateFaq');
            Route::delete('/delete/{id}', 'deleteFaq');
        });

        Route::prefix('media')->group(function () {
            Route::get('', 'allPhotos');
            Route::post('add', 'addNewPhoto');
            Route::get('/details/{id}', 'getPhotoDetails');
            Route::put('/update/{id}', 'updatePhoto');
            Route::delete('/delete/{id}', 'deletePhoto');
        });
    });

    Route::controller(TeamManagerController::class)->group(function () {

        Route::prefix('team')->group(function () {
            Route::get('', 'allTeams');
            Route::post('add', 'addTeam');
            Route::get('/details/{id}', 'getTeamDetails');
            Route::put('/update/{id}', 'updateTeam');
            Route::delete('/delete/{id}', 'deleteTeam');
        });
    });

    Route::controller(CareerBlogManagerController::class)->group(function () {
        Route::prefix('careers')->group(function () {
            Route::get('/', 'allApplications');
            Route::post('add', 'addNewApplication');
            Route::get('/details/{id}', 'getApplicationDetails');
            Route::put('/update/{id}', 'updateApplication');
            Route::delete('/delete/{id}', 'deleteApplication');
        });
        Route::prefix('blogs')->group(function () {
            Route::get('', 'allBlogs');
            Route::post('add', 'addNewBlog');
            Route::get('/details/{id}', 'getBlogDetails');
            Route::put('/update/{id}', 'updateBlog');
            Route::delete('/delete/{id}', 'deleteBlog');
        });
    });

    Route::prefix('profile')->controller(ProfileController::class)->group(function () {
        Route::get('', 'profile');
        Route::post('update', 'updateProfile');
        Route::post('update-password', 'changePassword');

        Route::post('logout', 'logout');
    });
});
