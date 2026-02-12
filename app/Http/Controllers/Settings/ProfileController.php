<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ProfileDeleteRequest;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(Request $request): Response
    {
        return Inertia::render('settings/Profile', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->forceFill(['email_verified_at' => null]);
        }

        $user->save();

        return back()->with('status', 'profile-updated');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Delete old avatar (stored as "/storage/avatars/....")
        if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
            $relative = substr($user->avatar, strlen('/storage/')); // "avatars/xxx.webp"
            Storage::disk('public')->delete($relative);
        }

        // Store new avatar in "storage/app/public/avatars"
        $path = $validated['avatar']->store('avatars', 'public'); // "avatars/xxx.webp"

        // Save as public URL so frontend can display directly
        $user->forceFill([
            'avatar' => Storage::url($path), // "/storage/avatars/xxx.webp"
        ])->save();

        return back()->with('status', 'avatar-updated');
    }

    public function destroy(ProfileDeleteRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Optional: delete avatar file too
        if ($user->avatar && str_starts_with($user->avatar, '/storage/')) {
            $relative = substr($user->avatar, strlen('/storage/'));
            Storage::disk('public')->delete($relative);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
