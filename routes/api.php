<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ResumeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Autenticação para aplicativos (mobile)
Route::post('/login', [AuthController::class, 'apiLogin'])->name('api.login');
Route::post('/logout', [AuthController::class, 'apiLogout'])->middleware('auth:sanctum')->name('api.logout');

// Cadastro de currículo vindo de formulário externo
Route::post('/api/external/resumes', [ResumeController::class, 'storeExternalResume'])->name('external.resumes.store');

// Listagens (mobile) - protegidas por token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/jobs', [JobController::class, 'apiIndex'])->name('api.jobs.index');
    Route::get('/companies', [CompanyController::class, 'apiIndex'])->name('api.companies.index');
    Route::get('/resumes', [ResumeController::class, 'apiIndex'])->name('api.resumes.index');
    Route::get('/interviews', [InterviewController::class, 'apiIndex'])->name('api.interviews.index');
});
