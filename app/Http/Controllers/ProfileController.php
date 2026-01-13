<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of profiles.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Profile::query();
            
            // Filter only non-deleted records
            $query->whereNull('deleted_at');
            
            // Apply filters if provided
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('display_name', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%")
                      ->orWhere('country', 'like', "%{$search}%");
                });
            }
            
            if ($request->has('gender')) {
                $query->where('gender', $request->gender);
            }
            
            if ($request->has('language')) {
                $query->where('language', $request->language);
            }
            
            // Pagination
            $perPage = $request->get('per_page', 15);
            $profiles = $query->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'message' => 'Profiles retrieved successfully.',
                'data' => $profiles->items(),
                'meta' => [
                    'current_page' => $profiles->currentPage(),
                    'last_page' => $profiles->lastPage(),
                    'per_page' => $profiles->perPage(),
                    'total' => $profiles->total(),
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve profiles.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created profile.
     */
    public function store(StoreProfileRequest $request): JsonResponse
    {
        try {
            $profile = Profile::create($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Profile created successfully.',
                'data' => $profile,
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create profile.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified profile.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $profile = Profile::whereNull('deleted_at')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'message' => 'Profile retrieved successfully.',
                'data' => $profile,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Profile not found.',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Update the specified profile.
     */
    public function update(UpdateProfileRequest $request, string $id): JsonResponse
    {
        try {
            $profile = Profile::whereNull('deleted_at')->findOrFail($id);
            $profile->update($request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully.',
                'data' => $profile->fresh(),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Soft delete the specified profile.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $profile = Profile::whereNull('deleted_at')->findOrFail($id);
            $profile->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Profile deleted successfully.',
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete profile.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Restore a soft-deleted profile.
     */
    public function restore(string $id): JsonResponse
    {
        try {
            $profile = Profile::withTrashed()->findOrFail($id);
            
            if (!$profile->trashed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profile is not deleted.',
                ], 400);
            }
            
            $profile->restore();
            
            return response()->json([
                'success' => true,
                'message' => 'Profile restored successfully.',
                'data' => $profile,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to restore profile.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Permanently delete a profile.
     */
    public function forceDelete(string $id): JsonResponse
    {
        try {
            $profile = Profile::withTrashed()->findOrFail($id);
            $profile->forceDelete();
            
            return response()->json([
                'success' => true,
                'message' => 'Profile permanently deleted.',
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to permanently delete profile.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * List only trashed profiles.
     */
    public function trashed(): JsonResponse
    {
        try {
            $profiles = Profile::onlyTrashed()->get();
            
            return response()->json([
                'success' => true,
                'message' => 'Deleted profiles retrieved successfully.',
                'data' => $profiles,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve deleted profiles.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}