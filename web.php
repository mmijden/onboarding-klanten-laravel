<?php

use App\Http\Controllers\OnboardingController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as VerifyCsrfTokenMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(OnboardingController::class)->group(function () {
    Route::get('/html/nietmanaged.html', 'showNietManaged');
    Route::get('/html/managed.html', 'showManaged');
    Route::get('/html/secureconnected.html', 'showSecureConnected');

    Route::post('/submit_niet_managed', 'submitNietManaged')->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);
    Route::get('/submit_niet_managed', 'listSubmissions');

    Route::post('/tenant-api-client-create', 'tenantApiClientCreate')->withoutMiddleware([VerifyCsrfTokenMiddleware::class]);

    Route::get('/greenlake_workspaces', 'listGreenlakeWorkspaces');
    Route::get('/latest_workspace_match', 'latestWorkspaceMatch');
    Route::get('/auth/callback', 'authCallback');
});
