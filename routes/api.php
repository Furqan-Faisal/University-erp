<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\PublicApiController;
use App\Http\Controllers\Api\ApplicantAuthController;
use App\Http\Controllers\Api\AdmissionApplicationApiController;

/*
|--------------------------------------------------------------------------
| Public React Frontend API
|--------------------------------------------------------------------------
| Everything here serves the guest-facing React SPA only. The internal
| ERP (Admin/Teacher/Student/Accountant/ExamOffice portals) keeps using
| routes/web.php + Blade exactly as before — none of that is touched.
|
| Auth model: Sanctum SPA (session/cookie) auth on the existing
| 'applicant' guard. The React app must call GET /sanctum/csrf-cookie
| once (same-origin, credentials: 'include') before register/login.
*/

// ---- Fully public, no auth ----
Route::get('/home', [PublicApiController::class, 'home'])->name('api.home');
Route::get('/about', [PublicApiController::class, 'about'])->name('api.about');
Route::get('/faculties', [PublicApiController::class, 'faculties'])->name('api.faculties.index');
Route::get('/faculties/{faculty}', [PublicApiController::class, 'faculties'])->name('api.faculties.show');
Route::get('/admissions', [PublicApiController::class, 'admissions'])->name('api.admissions');
Route::get('/programs', [PublicApiController::class, 'programs'])->name('api.programs');
Route::post('/contact', [PublicApiController::class, 'contactSubmit'])->name('api.contact.submit');

Route::get('/admissions/apply/success/{reference}', [AdmissionApplicationApiController::class, 'success'])
    ->name('api.admissions.apply.success');

// ---- Applicant auth (Sanctum SPA / session) ----
Route::post('/applicant/register', [ApplicantAuthController::class, 'register'])->name('api.applicant.register');
Route::post('/applicant/login', [ApplicantAuthController::class, 'login'])->name('api.applicant.login');

Route::get('/applicant/me', [ApplicantAuthController::class, 'me'])->name('api.applicant.me');

Route::middleware('auth:applicant')->group(function () {
    Route::post('/applicant/logout', [ApplicantAuthController::class, 'logout'])->name('api.applicant.logout');

    Route::post('/admissions/apply', [AdmissionApplicationApiController::class, 'store'])
        ->name('api.admissions.apply.store');
    Route::get('/applicant/applications', [AdmissionApplicationApiController::class, 'myApplications'])
        ->name('api.applicant.applications');
    Route::get('/admissions/apply/challan/{challan}/download', [AdmissionApplicationApiController::class, 'downloadChallan'])
        ->name('api.admissions.apply.challan');
});
