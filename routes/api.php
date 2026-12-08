<?php

use App\Http\Controllers\Api\AuctionSheetVerificationController;
use App\Http\Controllers\Api\CarFinanceController;
use App\Http\Controllers\Api\CarInspectionRequestController;
use App\Http\Controllers\Api\CarModelController;
use App\Http\Controllers\Api\CarOwnershipRequestController;
use App\Http\Controllers\Api\CarRegistrationRequestController;
use App\Http\Controllers\Api\FuelPriceController;
use App\Http\Controllers\Api\MyServiceBookingController;
use App\Http\Controllers\Api\SellForMeRequestController;
use App\Http\Controllers\Api\StartupAdController;
use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/* Authenticated Routes */

    Route::middleware('auth:sanctum')->post('car-service-lead/opened', [\App\Http\Controllers\Api\CarServiceLeadController::class, 'opened']);
Route::middleware('auth:sanctum')->post(
    'user-engagement/opened',
    [\App\Http\Controllers\Api\UserEngagementController::class, 'opened']
);
Route::group(['middleware' => ['auth:sanctum']], static function () {
    Route::post('reset-password', [ApiController::class, 'resetPassword']);
    Route::get('get-package', [ApiController::class, 'getPackage']);
    Route::get('get-service-packages', [ApiController::class, 'getServicePackages']);
    Route::post('update-profile', [ApiController::class, 'updateProfile']);
    Route::delete('delete-user', [ApiController::class, 'deleteUser']);
    Route::get('get-user-info', [ApiController::class, 'getUser']);

    Route::get('my-items', [ApiController::class, 'getItem']);
    Route::post('add-item', [ApiController::class, 'addItem']);
    Route::post('update-item', [ApiController::class, 'updateItem']);
    Route::post('delete-item', [ApiController::class, 'deleteItem']);
    Route::post('update-item-status', [ApiController::class, 'updateItemStatus']);
    Route::get('item-buyer-list', [ApiController::class, 'getItemBuyerList']);

    Route::post('renew-item', [ApiController::class, 'renewItem']);

    Route::post('assign-free-package', [ApiController::class, 'assignFreePackage']);
    Route::post('make-item-featured', [ApiController::class, 'makeFeaturedItem']);
    Route::post('manage-favourite', [ApiController::class, 'manageFavourite']);
    Route::post('add-reports', [ApiController::class, 'addReports']);
    Route::get('get-notification-list', [ApiController::class, 'getNotificationList']);
    Route::get('get-limits', [ApiController::class, 'getLimits']);
    Route::get('get-favourite-item', [ApiController::class, 'getFavouriteItem']);

    Route::get('get-payment-settings', [ApiController::class, 'getPaymentSettings']);
    Route::post('payment-intent', [ApiController::class, 'getPaymentIntent']);
    Route::get('payment-transactions', [ApiController::class, 'getPaymentTransactions']);

    /* Chat Module */
    Route::post('item-offer', [ApiController::class, 'createItemOffer']);
    Route::get('chat-list', [ApiController::class, 'getChatList']);
    Route::post('send-message', [ApiController::class, 'sendMessage']);
    Route::get('chat-messages', [ApiController::class, 'getChatMessages']);

    Route::post('in-app-purchase', [ApiController::class, 'inAppPurchase']);

    Route::post('block-user', [ApiController::class, 'blockUser']);
    Route::post('unblock-user', [ApiController::class, 'unblockUser']);
    Route::get('blocked-users', [ApiController::class, 'getBlockedUsers']);

    Route::post('add-item-review', [ApiController::class, 'addItemReview']);
    Route::get('my-review', [ApiController::class, 'getMyReview']);
    Route::post('add-review-report', [ApiController::class, 'addReviewReport']);

    Route::get('verification-fields', [ApiController::class, 'getVerificationFields']);
    Route::post('send-verification-request', [ApiController::class, 'sendVerificationRequest']);
    Route::get('verification-request', [ApiController::class, 'getVerificationRequest']);
    Route::post('bank-transfer-update', [ApiController::class, 'bankTransferUpdate']);

    Route::post('job-apply', [ApiController::class, 'applyJob']);
    Route::get('get-job-applications', [ApiController::class, 'recruiterApplications']);
    Route::get('my-job-applications', [ApiController::class, 'myJobApplications']);
    Route::post('update-job-applications-status', [ApiController::class, 'updateJobStatus']);
    Route::post('logout', [ApiController::class, 'logout']);

    Route::get('my-service-bookings', [MyServiceBookingController::class, 'index']);
    Route::post('car-inspection-requests', [CarInspectionRequestController::class, 'store']);
Route::get('car-inspection-price-quote', [CarInspectionRequestController::class, 'quote']);
    Route::post('sell-for-me-requests', [SellForMeRequestController::class, 'store']);
    Route::post('car-registration-requests', [CarRegistrationRequestController::class, 'store']);
    Route::post('car-ownership-requests', [CarOwnershipRequestController::class, 'store']);
    Route::post('car-finance-requests', [CarFinanceController::class, 'store']);
    Route::post('auction-sheet-verification-requests', [AuctionSheetVerificationController::class, 'store']);
});

/* Non Authenticated Routes */
Route::get('car-finance-banks', [CarFinanceController::class, 'banks']);
Route::get('fuel-prices/latest', [FuelPriceController::class, 'latest']);
Route::get('startup-ads', [StartupAdController::class, 'random']);
Route::get('auction-sheet-verification-price', [AuctionSheetVerificationController::class, 'price']);
Route::post('password-reset/request', [ApiController::class, 'requestPasswordResetOtp']);
Route::post('password-reset/verify', [ApiController::class, 'verifyPasswordResetOtp']);
Route::post('password-reset/complete', [ApiController::class, 'completePasswordReset']);
Route::get('user-exists', [ApiController::class, 'userExists']);
Route::get('get-currencies', [ApiController::class, 'getCurrencies']);
Route::get('get-car-models', [CarModelController::class, 'index']);
Route::get('get-otp', [ApiController::class, 'getOtp']);
Route::get('verify-otp', [ApiController::class, 'verifyOtp']);
Route::get('get-package', [ApiController::class, 'getPackage']);
Route::get('get-service-packages', [ApiController::class, 'getServicePackages']);
Route::get('get-languages', [ApiController::class, 'getLanguages']);
Route::post('user-signup', [ApiController::class, 'userSignup']);
Route::post('set-item-total-click', [ApiController::class, 'setItemTotalClick']);
Route::get('get-system-settings', [ApiController::class, 'getSystemSettings']);
Route::get('app-payment-status', [ApiController::class, 'appPaymentStatus']);
Route::get('get-customfields', [ApiController::class, 'getCustomFields']);
Route::get('get-item', [ApiController::class, 'getItem']);
Route::get('get-slider', [ApiController::class, 'getSlider']);
Route::get('get-report-reasons', [ApiController::class, 'getReportReasons']);
Route::get('get-categories', [ApiController::class, 'getSubCategories']);
Route::get('get-parent-categories', [ApiController::class, 'getParentCategoryTree']);
Route::get('get-featured-section', [ApiController::class, 'getFeaturedSection']);
Route::get('blogs', [ApiController::class, 'getBlog']);
Route::get('news', [ApiController::class, 'getNews']);
Route::get('blog-tags', [ApiController::class, 'getAllBlogTags']);
Route::get('faq', [ApiController::class, 'getFaqs']);
Route::get('tips', [ApiController::class, 'getTips']);
Route::get('countries', [ApiController::class, 'getCountries']);
Route::get('states', [ApiController::class, 'getStates']);
Route::get('cities', [ApiController::class, 'getCities']);
Route::get('areas', [ApiController::class, 'getAreas']);
Route::post('contact-us', [ApiController::class, 'storeContactUs']);
Route::get('seo-settings', [ApiController::class, 'seoSettings']);
Route::get('get-seller', [ApiController::class, 'getSeller']);
Route::get('get-categories-demo', [ApiController::class, 'getCategories']);
Route::get('get-location', [ApiController::class, 'getLocationFromCoordinates']);
Route::get('get-item-slug', [ApiController::class, 'getItemSlugs']);
Route::get('get-categories-slug', [ApiController::class, 'getCategoriesSlug']);
Route::get('get-blogs-slug', [ApiController::class, 'getBlogsSlug']);
Route::get('get-featured-section-slug', [ApiController::class, 'getFeatureSectionSlug']);
Route::get('get-seller-slug', [ApiController::class, 'getSellerSlug']);


Route::middleware('auth:sanctum')->get(
    'car-inspection-report/request/{requestId}',
    [\App\Http\Controllers\CarInspectionReportController::class, 'apiReport']
);
