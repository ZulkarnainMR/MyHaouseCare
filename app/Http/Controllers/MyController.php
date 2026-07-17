<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class MyController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function Login(Request $request) 
    {
        $request->validate([
            "email" => "required|email",
            "password" => "required|min:3",
        ]);

        $user = Pengguna::where('email', $request->email)->first();

        if ($user && $request->password == $user->password) {
            // Clear any existing session first
            Session::flush();
            
            // Set new session data
            Session::put("user_id", $user->id);
            Session::put("username", $user->email); 
            Session::put("fullname", $user->fullname);
            Session::put("userlevel", $user->userlevel);
            
            // Save session immediately
            Session::save();
            
            // Redirect to dashboard
            return redirect()->route('dashboard');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password salah!');
    }

    public function Logout()
    {
        // Clear all session data
        Session::flush();
        
        // Redirect to login page
        return redirect()->route('login')->with('success', 'Anda telah berjaya log keluar.');
    }

    public function Register(Request $request) 
    {
        $request->validate([
            'fullname' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:pengguna,email',
            'password' => 'required|min:6|max:20',
            'no_tel'   => 'nullable|string', 
            'alamat'   => 'nullable|string', 
        ]);

        try {
            Pengguna::create([
                'fullname'  => $request->fullname,
                'email'     => $request->email,    
                'password'  => $request->password,
                'no_tel'    => $request->no_tel, 
                'alamat'    => $request->alamat, 
                'userlevel' => 'user',
            ]);

            return redirect()->route('login')->with('success', 'Pendaftaran berjaya! Sila login.');
            
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Pendaftaran gagal: ' . $e->getMessage());
        }
    }
}