<?php

namespace App\Http\Controllers\Collector;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Collector;
use App\Models\Payment;
class CollectorAuthController extends Controller
{
    // Collector Registration Form
    public function register()
    {
        return view('collector.collector-register');
    }

    // Handle Collector Registration
    
public function handleRegister(Request $request)
{
    // 👇 Add this line to debug
    // dd($request->all());
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:collectors',
        'phone_number' => 'required|numeric|digits_between:10,12',
        'password' => 'required|string|min:8|confirmed',
    ]);

    Collector::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone_number' => $request->phone_number,
        'password' => Hash::make($request->password),
        'type' => '0',
    ]);

    return redirect()->route('collector.login')->with('success', 'Registration successful. Please login.');
}

    // Collector Login Form
    public function login()
    {
        return view('collector.collector-login');
    }

    public function handleLogin(Request $request)
{
    $credentials = $request->only('email', 'password');
    $credentials['type'] = '0'; // collector

    if (Auth::guard('collector')->attempt($credentials)) {
        return redirect()->intended('/collector/dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials']);
}

public function index(Request $request)
{
    $search = $request->input('search');

    $donations = Payment::where('collector_id', Auth::guard('collector')->id())
        ->when($search, function ($query, $search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        })
        ->with('user')
        ->orderBy('date', 'desc')
        ->paginate(10) // Use pagination for better UX
        ->withQueryString();

    return view('collector.donations.index', compact('donations', 'search'));
}
}
