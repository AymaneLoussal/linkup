<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Models\User;



class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Update name & email
        $user->fill($request->validated());

        // Handle profile photo
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profiles', config('filesystems.uploads'));

            // Delete old photo if exists
            if ($user->profile_photo) {
                Storage::disk(config('filesystems.uploads'))->delete($user->profile_photo);
            }

            $user->profile_photo = $path;
        }

        // Reset email verification if email changed
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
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

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
    public function show(User $user)
    {
        $posts = $user->posts()
            ->with(['user', 'likes', 'comments.user'])
            ->latest()
            ->get();

        $me = auth()->user();
        $friendStatus = $me && $me->id !== $user->id ? $me->friendStatusWith($user->id) : null;
        $pendingRequest = $friendStatus === 'received' ? $me->pendingRequestFrom($user->id) : null;
        $friendCount = $user->friendsIds()->count();

        return view('profile.show', compact('user', 'posts', 'friendStatus', 'pendingRequest', 'friendCount'));
    }
}
