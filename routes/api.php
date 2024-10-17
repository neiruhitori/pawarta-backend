<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GroupContactController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EmailReportController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ApiKeyController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('signup', [UserController::class, 'signup']);
Route::post('login', [UserController::class, 'login']);
Route::get('users', [UserController::class, 'index']);
Route::get('user-stats', [UserController::class, 'getUserStats']);
Route::get('daily-verification-data', [UserController::class, 'getDailyVerificationData']);
Route::get('daily-license-data', [UserController::class, 'getDailyLicenseData']);
Route::put('/user/{user_id}', [UserController::class, 'updateProfile']);
Route::delete('/users/{id}', [UserController::class, 'destroy']);
Route::put('users/{id}', [UserController::class, 'update']);
Route::get('logout', [UserController::class, 'logout']);
Route::post('send-verification-email', [UserController::class, 'sendVerificationEmail']);
Route::get('/verify-email/{verificationCode}', [UserController::class, 'verifyEmail']);
Route::get('/get-user-token', [UserController::class, 'getToken']);

Route::middleware('token.auth')->get('/get-api-key', [UserController::class, 'getApiKey']);

Route::get('contacts', [ContactController::class, 'index']);
Route::post('contacts', [ContactController::class, 'store']);
Route::put('contacts/bulk', [ContactController::class, 'bulkUpload']);
Route::post('contacts/bulk', [ContactController::class, 'bulkUpload']);
Route::delete('/contacts/{id}', [ContactController::class, 'destroy']);
Route::put('contacts/{id}', [ContactController::class, 'update']);

Route::get('groups', [GroupController::class, 'index']);
Route::post('groups', [GroupController::class, 'store']);
Route::put('groups/bulk', [GroupController::class, 'bulkUpload']);
Route::post('groups/bulk', [GroupController::class, 'bulkUpload']);
Route::get('groups/{id}/contacts', [GroupController::class, 'getContacts']);
Route::put('groups/{id}', [GroupController::class, 'update']);
Route::put('groups/{id}/contacts', [GroupController::class, 'updateContacts']);
Route::delete('/groups/{id}', [GroupController::class, 'destroy']);
Route::post('/groups/{groupId}/contacts', [GroupController::class, 'addContactToGroup']);
Route::delete('/groups/{groupId}/contacts/{contactId}', [GroupController::class, 'removeContactFromGroup']);
Route::get('/groups/{id}/contacts', [GroupController::class, 'getGroupContacts']);

Route::get('/group-contacts', [GroupContactController::class, 'index']);
Route::post('/group-contacts', [GroupContactController::class, 'store']);
Route::get('/group-contacts/{groupId}/contacts', [GroupContactController::class, 'getContacts']);

Route::get('/reports', [ReportController::class, 'index']);
Route::post('/reports', [ReportController::class, 'store']);

Route::get('email-reports', [EmailReportController::class, 'index']);
Route::get('email-reports/{id}', [EmailReportController::class, 'show']);
Route::post('email-reports', [EmailReportController::class, 'store']);
Route::put('email-reports/{id}', [EmailReportController::class, 'update']);
Route::delete('email-reports/{id}', [EmailReportController::class, 'destroy']);

Route::post('/send-email', [EmailController::class, 'sendEmail']);

Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);

Route::get('/reset-password', function (Request $request) {
    $token = $request->query('token');
    $email = $request->query('email');

    return redirect()->away('http://pawarta.awandigital.id/reset-password?token=' . $token . '&email=' . urlencode($email));
});
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.reset');

Route::post('/generate-qr', [QrCodeController::class, 'generate']);
Route::post('/upload', [FileController::class, 'upload']);

Route::middleware(['cors'])->group(function () {
    Route::post('/send-bulk-message', [MessageController::class, 'sendBulkMessage']);
});
Route::post('/send-test-message', [MessageController::class, 'sendTestMessage']);
Route::post('/update-user-template', [MessageController::class, 'updateUserTemplate']);
Route::get('/get-user-template/{userId}', [MessageController::class, 'getUserTemplate']);
Route::post('/send-message-template', [MessageController::class, 'sendMessageWithTemplate']);
