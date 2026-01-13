<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    
    // API documentation/info
    Route::get('/', function () {
        return response()->json([
            'status' => 'success',
            'message' => 'Profile API v1.0',
            'endpoints' => [
                'GET    /api/v1/profiles' => 'List all profiles',
                'POST   /api/v1/profiles' => 'Create a profile',
                'GET    /api/v1/profiles/{uuid}' => 'Get a profile',
                'PUT    /api/v1/profiles/{uuid}' => 'Update a profile',
                'DELETE /api/v1/profiles/{uuid}' => 'Soft delete a profile',
                'POST   /api/v1/profiles/{uuid}/restore' => 'Restore deleted profile',
                'DELETE /api/v1/profiles/{uuid}/force' => 'Permanently delete profile',
                'GET    /api/v1/profiles/trashed' => 'List deleted profiles',
            ]
        ]);
    });
    
    // Main CRUD routes
    Route::apiResource('profiles', ProfileController::class);
    
    // Soft delete routes
    Route::post('profiles/{id}/restore', [ProfileController::class, 'restore']);
    Route::delete('profiles/{id}/force', [ProfileController::class, 'forceDelete']);
    Route::get('profiles/trashed', [ProfileController::class, 'trashed']);
    
});