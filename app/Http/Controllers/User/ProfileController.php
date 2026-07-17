<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function edit()
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        if (!$user) {
            return redirect('/home')->with('error', 'User not found');
        }

        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email,' . $user->id,
            'no_tel' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        Session::put('username', $user->email);
        Session::put('fullname', $user->fullname);

        return redirect()
            ->route('user.profile.edit')
            ->with('success', 'Profile berjaya dikemaskini!');
    }

    public function changePassword(Request $request)
    {
        $email = Session::get('username');
        $user = Pengguna::where('email', $email)->first();

        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Password semasa tidak betul!');
        }

        $user->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        return redirect()
            ->route('user.profile.edit')
            ->with('success', 'Password berjaya ditukar!');
    }
}