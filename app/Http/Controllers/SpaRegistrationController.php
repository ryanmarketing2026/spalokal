<?php

namespace App\Http\Controllers;

use App\Models\Spa;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SpaRegistrationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'account_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'max:100'],
            'owner_name' => ['required', 'string', 'max:255'],
            'business_contact_number' => ['required', 'string', 'max:32'],
            'business_email' => ['required', 'email', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'google_maps_location' => ['nullable', 'url', 'max:2048'],
            'description' => ['required', 'string', 'max:10000'],
            'treatment_rooms' => ['required', 'integer', 'min:1', 'max:1000'],
            'operating_hours' => ['required', 'string', 'max:255'],
            'business_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'business_photos' => ['nullable', 'array', 'max:10'],
            'business_photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'dti_sec_registration' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'business_permit' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'owner_valid_id' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'bir_registration' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'additional_permits' => ['nullable', 'array', 'max:10'],
            'additional_permits.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'accepted_terms' => ['accepted'],
        ]);

        $storedFiles = [];

        try {
            $spa = DB::transaction(function () use ($request, $validated, &$storedFiles): Spa {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['account_email'],
                    'password' => Hash::make($validated['password']),
                ]);

                $storeFile = function (string $field, string $directory, string $disk) use ($request, &$storedFiles): ?string {
                    if (! $request->hasFile($field)) {
                        return null;
                    }

                    $path = $request->file($field)->store($directory, $disk);
                    $storedFiles[] = [$disk, $path];

                    return $path;
                };

                $storeFiles = function (string $field, string $directory, string $disk) use ($request, &$storedFiles): array {
                    $paths = [];

                    foreach ($request->file($field, []) as $file) {
                        $path = $file->store($directory, $disk);
                        $storedFiles[] = [$disk, $path];
                        $paths[] = $path;
                    }

                    return $paths;
                };

                return Spa::create([
                    'user_id' => $user->id,
                    'business_name' => $validated['business_name'],
                    'business_type' => $validated['business_type'],
                    'owner_name' => $validated['owner_name'],
                    'business_contact_number' => $validated['business_contact_number'],
                    'business_email' => $validated['business_email'],
                    'region' => $validated['region'],
                    'province' => $validated['province'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'google_maps_location' => $validated['google_maps_location'] ?? null,
                    'description' => $validated['description'],
                    'treatment_rooms' => $validated['treatment_rooms'],
                    'operating_hours' => $validated['operating_hours'],
                    'business_logo_path' => $storeFile('business_logo', 'spas/logos', 'public'),
                    'business_photo_paths' => $storeFiles('business_photos', 'spas/photos', 'public'),
                    'dti_sec_registration_path' => $storeFile('dti_sec_registration', 'spa-verification', 'local'),
                    'business_permit_path' => $storeFile('business_permit', 'spa-verification', 'local'),
                    'owner_valid_id_path' => $storeFile('owner_valid_id', 'spa-verification', 'local'),
                    'bir_registration_path' => $storeFile('bir_registration', 'spa-verification', 'local'),
                    'additional_permit_paths' => $storeFiles('additional_permits', 'spa-verification', 'local'),
                    'verification_status' => 'pending',
                ]);
            });
        } catch (Throwable $exception) {
            foreach ($storedFiles as [$disk, $path]) {
                Storage::disk($disk)->delete($path);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Your business registration was submitted for verification.',
            'spa_id' => $spa->id,
            'verification_status' => $spa->verification_status,
            'redirect_url' => route('business.completed'),
        ], 201);
    }
}
