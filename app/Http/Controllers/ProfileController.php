<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    // Temporary demo user (id = 1)
    public function show()
    {
        $user = User::find(1);
        return view('profile', compact('user'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $file = $request->file('profile_picture');
        $fileName = time() . '.' . $file->getClientOriginalExtension();

        // save in public/uploads
        $file->move(public_path('uploads'), $fileName);

        $user = User::find(1);
        $user->profile_picture = 'uploads/' . $fileName;
        $user->save();

        return redirect()->back()->with('success', 'Profile picture uploaded successfully!');
    }
}
