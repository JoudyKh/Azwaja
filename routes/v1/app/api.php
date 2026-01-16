<?php

use App\Constants\Constants;
use App\Http\Controllers\Api\AdvertisementController;
use App\Http\Controllers\Api\Payment\StripeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BlogPostController;
use App\Http\Controllers\Api\BlogSectionController;
use App\Http\Controllers\Api\CareController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\DropdownListController;
use App\Http\Controllers\Api\FaqsController;
use App\Http\Controllers\Api\FaqsSectionController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\IgnoreController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\PrivacyController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SupportMessageController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\AppInfoController;
use Illuminate\Support\Facades\Route;



Route::prefix('/payment')->group(function () {
    Route::prefix('/stripe')->group(function () {
        Route::post('/webhook', [StripeController::class, 'handleWebhook']);
    });
});

/** @Auth */
Route::post('login', [AuthController::class, 'login'])->name('user.login');
Route::post('register', [AuthController::class, 'register'])->name('user.register');
Route::post('register/validate', [AuthController::class, 'registerValidation']);
Route::post('reset-password', [AuthController::class, 'resetPassword']);
Route::post('send/verification-code', [AuthController::class, 'sendVerificationCode']);
Route::post('check/verification-code', [AuthController::class, 'checkVerificationCode']);


/**@Unauthorized Apis */

/**@Home */
Route::get('home', [HomeController::class, 'index'])->name('home');
/**@users */
Route::prefix('users')->group(callback: function () {
    Route::get('/', [UserController::class, 'index'])->name('users');
    Route::get('/show/{user}', [UserController::class, 'show'])->name('user');
    Route::get('/active', [HomeController::class, 'activeUsers'])->name('activeUsers');
    Route::get('/pro', [HomeController::class, 'proUsers'])->name('proUsers');
    Route::get('/new', [HomeController::class, 'newUsers'])->name('newUsers');
    Route::get('/online', [HomeController::class, 'onlineUsers'])->name('onlineUsers');
    Route::get('/health-status', [HomeController::class, 'healthStatuses'])->name('healthStatus');
});

/**@DropdownLists */
Route::get('/input/lists', [UserController::class, 'userInputLists']);
Route::get('lists/{name}', [DropdownListController::class, 'index']);

/**@Blog */
Route::prefix('blog')->group(function () {
    Route::get('sections', [BlogSectionController::class, 'index']);
    Route::prefix('posts')->group(function () {
        Route::get('/', [BlogPostController::class, 'index']);

        Route::get('/{title}', [BlogPostController::class, 'show']);
    });
});

/**@FaqsSections */
Route::prefix('faqs-sections')->group(function () {
    Route::get('/', [FaqsSectionController::class, 'index']);
    Route::get('/{section}', [FaqsSectionController::class, 'show']);

    /**@FaqsSection */
    Route::prefix('{section}/faqs')->group(function () {
        Route::get('/', [FaqsController::class, 'index']);
        Route::get('/{faq}', [FaqsController::class, 'show']);
    });
});

/**@Ads */
Route::prefix('ads')->group(function () {
    Route::get('/{position}', [AdvertisementController::class, 'getAd']);
    Route::post('/{ad}/click', [AdvertisementController::class, 'postAdClick']);
});


/**@App Info */
Route::prefix('info')->group(function () {
    Route::get('/all', [AppInfoController::class, 'index']);
});

/**@supportMessages */
Route::prefix('support/messages')->group(function () {
    Route::post('/', [SupportMessageController::class, 'store']);
});

Route::group(['middleware' => ['auth:api', 'last.active']], function () {

    Route::prefix('/payment')->group(function () {
        Route::prefix('/stripe')->group(function () {
            Route::post('/payment-intent', [StripeController::class, 'createPaymentIntent']);
        });

    });

    /** @Auth */
    Route::get('/notifications', [NotificationController::class, 'getNotifications']);

    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('/check/auth', [AuthController::class, 'authCheck']);
    Route::get('profile', [AuthController::class, 'profile']);
    Route::post('active', [AuthController::class, 'activeAccount']);
    Route::middleware('has.features:' . Constants::FEATURES[1])->get('profile/visitors', [AuthController::class, 'profileVisitors'])->name('profile.visitors');
    ;
    Route::put('profile/update', [AuthController::class, 'updateProfile']);
    Route::put('settings/chat/update', [AuthController::class, 'updateChatSettings']);
    Route::put('settings/general/update', [AuthController::class, 'updateGeneralSettings']);
    Route::middleware('has.features:' . Constants::FEATURES[5])->put('settings/notifications/update', [AuthController::class, 'updateNotificationsSettings']);
    Route::get('settings', [AuthController::class, 'getSettings']);
    Route::put('change-password', [AuthController::class, 'changePassword']);


    /** @profileImage Privacy */
    Route::prefix('users')->group(function () {
        Route::post('{user}/profile/{status}/picture', [PrivacyController::class, 'manageProfilePicPrivacy']);
        Route::get('profile/picture/privilege/users', [PrivacyController::class, 'profilePicturePrivilegeUsers']);
    });
    /**@chatSystem */
    Route::prefix('chat')->group(function () {
        Route::get('/users', [ChatController::class, 'index']);
        Route::delete('/users/{user}', [ChatController::class, 'deleteUserChat']);
        Route::get('/users/{userId}/messages', [ChatController::class, 'userMessages']);
        Route::post('/users/{user}/messages', [ChatController::class, 'store']);
        Route::delete('/users/{user}/messages/{message}', [ChatController::class, 'delete']);
    });


    /**@care */
    Route::middleware('has.features:' . Constants::FEATURES[2])->prefix('care')->group(function () {
        Route::post('/', [CareController::class, 'store'])->name('care.store');
        Route::delete('{id}/delete', [CareController::class, 'destroy'])->name('care.delete');
        Route::get('caring', [CareController::class, 'caring'])->name('care.caring');
        Route::get('cared', [CareController::class, 'cared'])->name('care.cared');
    });


    /**@ignore */
    Route::prefix('ignore')->group(function () {
        Route::post('/', [IgnoreController::class, 'store'])->name('ignore.store');
        Route::delete('{id}/delete', [IgnoreController::class, 'destroy'])->name('ignore.delete');
        // users that i have ignored
        Route::get('ignoring', [IgnoreController::class, 'ignoring'])->name('ignore.ignoring');
        // users that ignored me
        Route::get('ignored', [IgnoreController::class, 'ignored'])->name('ignore.ignored');
    });

    /**@Reports */
    Route::prefix('reports')->group(function () {
        Route::post('/', [ReportController::class, 'store']);
    });

    Route::prefix('packages')->group(function () {
        Route::get('/', [PackageController::class, 'index']);
    
        Route::get('mine',[PackageController::class, 'showMine']);

    });

});
Route::prefix('packages')->group(function () {
    Route::get('/', [PackageController::class, 'index']);

});
