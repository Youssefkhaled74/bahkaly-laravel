<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BusinessController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\OccasionController;
use App\Http\Controllers\Api\ContestController;
use App\Http\Controllers\Api\CompositionController;
use App\Http\Controllers\Api\MediaLibraryController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\FamilySuggestionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return $request->user();
//});

Route::group(['middleware' => ['api', 'limitReq']], function ($router) {

    Route::group(['prefix' => 'auth'], function ($router) {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('regenerate-code', [AuthController::class, 'regenerateCode']);
        Route::post('mobile-check', [AuthController::class, 'mobileCheck']);
        Route::get('check-token', [AuthController::class, 'checkToken']);

        Route::post('send-reset-code', [AuthController::class, 'sendResetCodePassword']);
        Route::post('verify-reset-code', [AuthController::class, 'verifyResetCodePassword']);
        Route::post('reset', [AuthController::class, 'resetPassword']);
    });

    Route::group(['middleware' => 'userActivation'], function ($router) {

        Route::group(['prefix' => 'auth'], function ($router) {
            Route::get('/', [AuthController::class, 'me']);
            Route::post('user/notifications/{offset?}/{limit?}', [AuthController::class, 'userNotifications']);
            Route::post('user/activation/{id}', [AuthController::class, 'userActivation']);
            Route::get('refresh', [AuthController::class, 'refresh']);
            Route::post('change-password', [AuthController::class, 'changePassword']);
            Route::post('/change-mobile-number', [AuthController::class, 'changeMobileNum']);
            Route::post('/update', [AuthController::class, 'userUpdate']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('delete-account', [AuthController::class, 'deleteAccount']);
        });

        Route::group(['prefix' => 'occasions'], function ($router) {
            Route::post('store', [OccasionController::class, 'store']);
            Route::post('update/{id?}', [OccasionController::class, 'update']);
            Route::get('details/{id?}', [OccasionController::class, 'details']);
            Route::get('get/{offset?}/{limit?}', [OccasionController::class, 'occasions']);
            Route::get('user/{offset?}/{limit?}', [OccasionController::class, 'userOccasions']);
            Route::get('accepte/{id?}', [OccasionController::class, 'accepte']);
        });

        Route::group(['prefix' => 'contest'], function ($router) {
            Route::post('store', [ContestController::class, 'store']);
            Route::post('update/{id?}', [ContestController::class, 'update']);
            Route::get('details/{id?}', [ContestController::class, 'details']);
            Route::get('get/{offset?}/{limit?}', [ContestController::class, 'contests']);
            Route::get('user/{offset?}/{limit?}', [ContestController::class, 'userContests']);
            Route::get('accepte/{id?}', [ContestController::class, 'accepte']);
        });

        Route::group(['prefix' => 'compositions'], function ($router) {
            Route::post('store', [CompositionController::class, 'store']);
            Route::post('update/{id?}', [CompositionController::class, 'update']);
            Route::get('details/{id?}', [CompositionController::class, 'details']);
            Route::get('get/{offset?}/{limit?}', [CompositionController::class, 'compositions']);
            Route::get('user/{offset?}/{limit?}', [CompositionController::class, 'userCompositions']);
        });

        Route::group(['prefix' => 'media-library'], function ($router) {
            Route::post('store', [MediaLibraryController::class, 'store']);
            Route::post('update/{id?}', [MediaLibraryController::class, 'update']);
            Route::get('details/{id?}', [MediaLibraryController::class, 'details']);
            Route::get('get/{offset?}/{limit?}', [MediaLibraryController::class, 'mediaLibraries']);
            Route::get('user/{offset?}/{limit?}', [MediaLibraryController::class, 'userMediaLibraries']);
        });

        Route::group(['prefix' => 'business'], function ($router) {
            Route::get('details/{id?}', [BusinessController::class, 'details']);
            Route::get('get/{offset?}/{limit?}', [BusinessController::class, 'business']);
        });

        Route::group(['prefix' => 'users'], function ($router) {
            Route::get('details/{id?}', [UserController::class, 'details']);
        });

        Route::group(['prefix' => 'family-suggestions'], function ($router) {
            Route::post('store', [FamilySuggestionController::class, 'store']);
        });
    });

    Route::post('test', [HomeController::class, 'test']);
    Route::get('info', [HomeController::class, 'info']);
    Route::get('cities', [HomeController::class, 'cities']);
    Route::get('countries', [HomeController::class, 'countries']);
    Route::get('qualifications', [HomeController::class, 'qualifications']);
    Route::get('prize-type', [HomeController::class, 'prize_type']);
    Route::get('slides', [HomeController::class, 'slides']);
    Route::get('accredited-users', [HomeController::class, 'accredited_users']);
});
