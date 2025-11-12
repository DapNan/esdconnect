<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('profile.profile', compact('user'));
    }
    public function editprofile()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }
    public function update(Request $request)
    {
        $user = \App\Models\User::find(Auth::id());

        $user->name = $request->name;

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
        }
        $user->kategori = $request->kategori;
        $user->bio = $request->bio;

        $user->save(); // ini pasti ada di Eloquent Model

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
