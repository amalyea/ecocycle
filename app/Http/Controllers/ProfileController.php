<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Profile page: personal data + (for donors) tracking of every donated item.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $data = ['user' => $user];

        if ($user->role === 'donor') {
            $tab = $request->query('tab', 'all');   // all | progress | completed
            $base = $user->items();

            $data['tab'] = $tab;
            $data['items'] = (clone $base)
                ->with('donationClaim', 'upcycleRequest', 'impactLog')
                ->when($tab === 'progress', fn ($q) => $q->whereDoesntHave('impactLog'))
                ->when($tab === 'completed', fn ($q) => $q->whereHas('impactLog'))
                ->latest()
                ->paginate(6)
                ->withQueryString()
                ->fragment('my-items');   // pagination links jump back to the list
            $data['counts'] = [
                'all'       => (clone $base)->count(),
                'progress'  => (clone $base)->whereDoesntHave('impactLog')->count(),
                'completed' => (clone $base)->whereHas('impactLog')->count(),
            ];
        }

        return view('profile.edit', $data);
    }

    /**
     * Settings page: change password + delete account.
     */
    public function settings(Request $request): View
    {
        return view('profile.settings', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Upload or replace the profile photo.
     * The browser already crops/resizes it to a small square JPEG (see profile/edit.blade.php).
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'avatar.uploaded' => 'The photo could not be uploaded, probably because it is too large.',
            'avatar.max'      => 'The photo must be 2 MB or smaller.',
        ]);

        $user = $request->user();
        $disk = Storage::disk(config('ecocycle.photo_disk'));
        $old = $user->avatar_path;

        $user->forceFill(['avatar_path' => $request->file('avatar')->store('avatars', config('ecocycle.photo_disk'))])->save();

        // Remove the previous photo so old files do not pile up
        if ($old) {
            $disk->delete($old);
        }

        return Redirect::route('profile.edit')->with('status', 'avatar-updated');
    }

    /**
     * Remove the profile photo (the initial is shown again).
     */
    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk(config('ecocycle.photo_disk'))->delete($user->avatar_path);
            $user->forceFill(['avatar_path' => null])->save();
        }

        return Redirect::route('profile.edit')->with('status', 'avatar-removed');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Remove the profile photo file too
        if ($user->avatar_path) {
            Storage::disk(config('ecocycle.photo_disk'))->delete($user->avatar_path);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}