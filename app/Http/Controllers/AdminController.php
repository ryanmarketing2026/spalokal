<?php

namespace App\Http\Controllers;

use App\Models\Spa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'spaCount' => Spa::count(),
            'pendingSpaCount' => Spa::where('verification_status', 'pending')->count(),
            'approvedSpaCount' => Spa::where('verification_status', 'approved')->count(),
            'userCount' => User::where('is_admin', false)->count(),
        ]);
    }

    public function spaApprovals(): View
    {
        return view('admin.spa-approvals', [
            'spas' => Spa::query()->with('user')->latest()->paginate(15),
        ]);
    }

    public function updateSpaStatus(Request $request, Spa $spa): RedirectResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'in:approved,rejected'],
        ]);

        $spa->update(['verification_status' => $validated['verification_status']]);

        return back()->with('status', 'Spa approval status updated.');
    }

    public function document(Spa $spa, string $document, ?int $index = null): StreamedResponse
    {
        [$disk, $path] = match ($document) {
            'business_logo' => ['public', $spa->business_logo_path],
            'business_photo' => ['public', $spa->business_photo_paths[$index ?? -1] ?? null],
            'dti_sec_registration' => ['local', $spa->dti_sec_registration_path],
            'business_permit' => ['local', $spa->business_permit_path],
            'owner_valid_id' => ['local', $spa->owner_valid_id_path],
            'bir_registration' => ['local', $spa->bir_registration_path],
            'additional_permit' => ['local', $spa->additional_permit_paths[$index ?? -1] ?? null],
            default => abort(404),
        };

        abort_if(blank($path) || ! Storage::disk($disk)->exists($path), 404);

        return Storage::disk($disk)->response($path, basename($path), ['Content-Disposition' => 'inline']);
    }

    public function users(): View
    {
        return view('admin.users', [
            'users' => User::query()
                ->select(['id', 'name', 'email', 'is_admin', 'created_at'])
                ->latest()
                ->paginate(20),
        ]);
    }
}
