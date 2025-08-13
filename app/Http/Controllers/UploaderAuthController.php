<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Uploader;

class UploaderAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('uploader.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (
            Auth::guard('uploader')->attempt([
                'email' => $request->email,
                'password' => $request->password
            ])
        ) {
            // login success
            return redirect()->route('uploader.dashboard');
        } else {
            // login failed
            return back()->withErrors(['email' => 'Invalid credentials']);
        }

    }

    public function logout()
    {
        Auth::guard('uploader')->logout();
        return redirect()->route('uploader.login');
    }
}
