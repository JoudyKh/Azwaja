<?php

use App\Constants\Constants;
use App\Http\Controllers\Api\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AdPositionController;
use App\Http\Controllers\Api\AdvertisementController;
use App\Http\Controllers\Api\AdvertisementCountryController;
use App\Http\Controllers\Api\AdvertisementViewController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogPostController;
use App\Http\Controllers\Api\BlogSectionController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\DropdownListController;
use App\Http\Controllers\Api\FaqsController;
use App\Http\Controllers\Api\FaqsSectionController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\SupportMessageController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\AppInfoController;
use App\Http\Controllers\TagsController;
use App\Models\Report;
use Illuminate\Support\Facades\Route;


/** @Auth Apis */
Route::post('/login', [AdminAuthController::class, 'login']);
Route::post('send/verification-code', [AuthController::class, 'sendVerificationCode']);
Route::post('reset-password', [AuthController::class, 'resetPassword']);
Route::post('check/verification-code', [AuthController::class, 'checkVerificationCode']);

/**Unauthorized Apis */

/**@DropdownLists */
Route::get('lists/{name}', [DropdownListController::class, 'index']);

Route::middleware(['auth:api', 'last.active', 'ability:' . Constants::ADMIN_ROLE])
    ->group(function () {
        /** @Auth */
        Route::get('/home', [HomeController::class, 'adminIndex']);
        Route::get('/statistics', [HomeController::class, 'getStatistics']);

        Route::get('/notifications', [NotificationController::class, 'getNotifications']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/check/auth', [AuthController::class, 'authCheck']);
        Route::get('/profile', [AdminAuthController::class, 'profile']);
        Route::get('/roles', [RoleController::class, 'index']);


        /**@DropdownLists */
        Route::post('lists/{name}', [DropdownListController::class, 'storeItem']);
        Route::put('lists/{name}/items/{item}', [DropdownListController::class, 'updateItem']);
        Route::get('lists/{name}/items/{item}', [DropdownListController::class, 'showItem']);
        Route::delete('lists/{name}/items/{item}', [DropdownListController::class, 'deleteItem']);

        /**@blogSections */
       



        Route::prefix('blog')->group(
            function () {

                Route::prefix('tags')->group(function () {
                    Route::get('/', action: [TagsController::class, 'index']);
                });

                Route::prefix('sections')->group(function () {
                    Route::get('/', action: [BlogSectionController::class, 'index']);
                });


                 /**@SectionPosts */
            Route::prefix('posts')->group(function () {
                Route::get('/', [BlogPostController::class, 'index']);
                Route::get('/{post}', [BlogPostController::class, 'show']);
                Route::post('/', [BlogPostController::class, 'store']);
                Route::post('/{post}', [BlogPostController::class, 'update']);
                Route::delete('/{post}', [BlogPostController::class, 'destroy']);
            });


          }    
        );

        /**@tags */
      



        /**@users */
        Route::prefix('users')->group(function () {
            Route::get('/', [UserController::class, 'index']);
            Route::get('/input/lists', [UserController::class, 'userInputLists']);
            Route::get('/{user}', [UserController::class, 'show']);

            Route::get('/{user}/packages', [PackageController::class, 'showUserPackages']);
            Route::post('/{user}/packages', [PackageController::class, 'subscribe']);
            Route::delete('/packages', [PackageController::class, 'unsubscribe']);


            Route::get('/{user}/token', [UserController::class, 'getUserToken']);
            Route::post('/', [UserController::class, 'store']);
            Route::put('/{user}', [UserController::class, 'update']);
            Route::delete('/{user}', [UserController::class, 'destroy']);
            Route::post('/import-excel', [UserController::class, 'import']);
            Route::get('/export-excel/file', [UserController::class, 'export']);
        });
        /**@users */
        Route::prefix('admins')->group(function () {
            Route::get('/', [AdminController::class, 'index']);
            Route::get('/{admin}', [AdminController::class, 'show']);
            Route::post('/', [AdminController::class, 'store']);
            Route::put('/{admin}', [AdminController::class, 'update']);
            Route::delete('/{admin}', [AdminController::class, 'destroy']);
        });


        /**@FaqsSections */
        Route::prefix('faqs-sections')->group(function () {
            Route::get('/', [FaqsSectionController::class, 'index']);
            Route::get('/{section}', [FaqsSectionController::class, 'show']);
            Route::post('/', [FaqsSectionController::class, 'store']);
            Route::put('/{section}', [FaqsSectionController::class, 'update']);
            Route::delete('/{section}', [FaqsSectionController::class, 'destroy']);

            /**@FaqsSection */
            Route::prefix('{section}/faqs')->group(function () {
                Route::get('/', [FaqsController::class, 'index']);
                Route::get('/{faq}', [FaqsController::class, 'show']);
                Route::post('/', [FaqsController::class, 'store']);
                Route::put('/{faq}', [FaqsController::class, 'update']);
                Route::delete('/{faq}', [FaqsController::class, 'destroy']);
            });
        });

        /**@Ads */
        Route::prefix('ads')->group(function () {
            Route::get('/', [AdvertisementController::class, 'index']);
            Route::get('/{advertisement}', [AdvertisementController::class, 'show']);
            Route::post('/', [AdvertisementController::class, 'store']);
            Route::put('/{advertisement}', [AdvertisementController::class, 'update']);
            Route::delete('/{advertisement}', [AdvertisementController::class, 'destroy']);
            Route::prefix('{advertisement}/countries')->group(function () {
                Route::get('/', [AdvertisementCountryController::class, 'index']);
                Route::post('/', [AdvertisementCountryController::class, 'store']);
                Route::delete('/{country}', [AdvertisementCountryController::class, 'destroy']);
            });
            Route::prefix('{advertisement}/positions')->group(function () {
                Route::get('/names/list', [AdPositionController::class, 'getPositionsNames']);
                Route::get('/', [AdPositionController::class, 'index']);
                Route::post('/', [AdPositionController::class, 'store']);
                Route::delete('/{position}', [AdPositionController::class, 'destroy']);
            });
            Route::prefix('{advertisement}/{type}')->group(function () {
                Route::get('/', [AdvertisementViewController::class, 'index']);
                Route::get('/countries', [AdvertisementViewController::class, 'viewsCountries']);
            });

        });
        /**@App Info */
        Route::prefix('info')->group(function () {
            Route::get('/all', [AppInfoController::class, 'index']);
            Route::post('/update/all', [AppInfoController::class, 'update']);
        });

        /**@supportMessages */
        Route::prefix('support/messages')->group(function () {
            Route::get('/', [SupportMessageController::class, 'index']);
            Route::delete('/{message}', [SupportMessageController::class, 'destroy']);
        });

        /**@Reports */
        Route::prefix('reports')->group(function () {
            Route::get('/', [ReportController::class, 'index']);
            Route::post('/{report}/reply', [ReportController::class, 'reportReply']);
            Route::delete('/{report}', [ReportController::class, 'destroy']);
        });
        /**Chats */
        Route::prefix('chat')->group(function () {
            Route::get('/users/{userId}/messages', [ChatController::class, 'userMessages']);
        });
        Route::prefix('packages')->group(function () {
            
            Route::get('/', [PackageController::class, 'index']);

            Route::post('/', [PackageController::class, 'store']);
            Route::get('/{package}', [PackageController::class, 'show']);
            Route::post('/{package}', [PackageController::class, 'update']);
            Route::delete('/{package}', [PackageController::class, 'destroy']);

            Route::post('{package}/subscribe', [PackageController::class, 'subscribe']);
            Route::delete('{id}/unsubscribe', [PackageController::class, 'unsubscribe']);

        });

        

        Route::get('/special', [PackageController::class, 'specials']);
        Route::post('/special', [PackageController::class, 'addSpecial']);
        Route::delete('/special/{id}', [PackageController::class, 'deleteSpecial']);

    });




