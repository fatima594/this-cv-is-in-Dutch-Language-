<?php
//
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AboutController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;


// مسار لتسجيل الدخول
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::post('/login', [RegisteredUserController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::middleware('auth:sanctum')->group(function () {
    Route::get('/about', [AboutController::class, 'index']); // جلب كل البيانات
    Route::post('/about', [AboutController::class, 'store']); // إضافة بيانات جديدة
Route::put('/about/{id}', [\App\Http\Controllers\Api\AboutController::class, 'update']);
    Route::delete('/about/{id}', [AboutController::class, 'destroy']);


});
