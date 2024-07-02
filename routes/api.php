<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GroupContactController;
use App\Http\Controllers\ReportController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->get('/contact', function (Request $request) {
    return $request->contact();
});

Route::middleware('auth:sanctum')->get('/group', function (Request $request) {
    return $request->group();
});

Route::post('signup', [UserController::class, 'signup']);

Route::post('login', [UserController::class, 'login']);

Route::get('users', [UserController::class, 'index']);

Route::get('user-stats', [UserController::class, 'getUserStats']);

Route::get('daily-verification-data', [UserController::class, 'getDailyVerificationData']);

Route::get('daily-license-data', [UserController::class, 'getDailyLicenseData']);

Route::get('contacts', [ContactController::class, 'index']);

Route::post('contacts', [ContactController::class, 'store']);

Route::put('contacts/bulk', [ContactController::class, 'bulkUpload']);

Route::post('contacts/bulk', [ContactController::class, 'bulkUpload']);

Route::get('groups', [GroupController::class, 'index']);

Route::post('groups', [GroupController::class, 'store']);

Route::put('/groups/bulk-upload', [GroupController::class, 'bulkUpload']);

Route::post('groups/bulk', [GroupController::class, 'bulkUpload']);

Route::get('groups/{id}/contacts', [GroupController::class, 'getContacts']);

Route::put('groups/{id}', [GroupController::class, 'update']);

Route::put('/groups/{id}/contacts', [GroupController::class, 'updateContacts']);

Route::get('/groups/{id}/contacts', [GroupController::class, 'getGroupContacts']);

Route::post('/groups/{groupId}/contacts', [GroupController::class, 'addContactToGroup']);

Route::delete('/groups/{groupId}/contacts/{contactId}', [GroupController::class, 'removeContactFromGroup']);

Route::get('/group-contacts', [GroupContactController::class, 'index']);

Route::post('/group-contacts', [GroupContactController::class, 'store']);

Route::get('/group-contacts/{groupId}/contacts', [GroupContactController::class, 'getContacts']);

Route::get('/reports', [ReportController::class, 'index']);

Route::post('/reports', [ReportController::class, 'store']);

Route::get('logout', [UserController::class, 'logout']);

Route::get('rents', [RentController::class, 'index']);

Route::post('send-verification-email', [UserController::class, 'sendVerificationEmail']);
Route::get('/verify-email/{verificationCode}', [UserController::class, 'verifyEmail']);

Route::put('/user/{user_id}', [UserController::class, 'updateProfile']);

Route::delete('/users/{id}', [UserController::class, 'destroy']);
Route::delete('/contacts/{id}', [ContactController::class, 'destroy']);
Route::delete('/groups/{id}', [GroupController::class, 'destroy']);

Route::put('users/{id}', [UserController::class, 'update']);
Route::put('contacts/{id}', [ContactController::class, 'update']);
Route::put('groups/{id}', [GroupController::class, 'update']);

Route::post('/generate-qr', [QrCodeController::class, 'generate']);
Route::post('/upload', [FileController::class, 'upload']);

Route::middleware(['cors'])->group(function () {
    Route::post('/send-bulk-message', [MessageController::class, 'sendBulkMessage']);
});
