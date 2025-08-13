<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Admin;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
class AdminAuthController extends Controller
{
    // Admin Registration Form
    public function register()
    {
        return view('auth.admin-register');
    }
    // Handle Admin Registration
    public function handleRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins',
            'phone_number' => 'required|numeric|digits_between:10,12',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'type' => '1',
        ]);

        return redirect()->route('admin.login')->with('success', 'Registration successful. Please login.');
    }
    // Admin Login Form
    public function login()
    {
        return view('auth.admin-login');
    }

    // Handle Admin Login
    public function handleLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Add 'type' condition for admin login:
        $credentials['type'] = '1';

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function index(Request $request)
    {
        $query = Payment::with(['user', 'collector', 'admin']);

        // Filter by user name
        if ($request->filled('name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        // Filter by place
        if ($request->filled('place')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('place', 'like', '%' . $request->place . '%');
            });
        }

        // Filter by date range
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        $donations = $query->paginate(10);

        return view('auth.donations.index', compact('donations'));
    }
    public function destroy($id)
    {
        $donation = Payment::findOrFail($id);
        $donation->delete();

        return redirect()
            ->route('admin.donations.index')
            ->with('success', 'Donation deleted successfully.');
    }


    public function today(Request $request)
    {
        $query = Payment::with(['user', 'collector', 'admin']);

        // Date range filter if selected
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        } else {
            // Default to today's donations
            $query->whereDate('date', Carbon::today());
        }

        // Optional filters
        if ($request->filled('name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        if ($request->filled('place')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('place', 'like', '%' . $request->place . '%');
            });
        }

        $donations = $query->paginate(10);

        return view('auth.donations.today', compact('donations'));
    }

    public function adminpayment()
    {
        $places = User::select('place')->distinct()->pluck('place');
        return view('auth.donations.donation-form', compact('places'));
    }
    ///Get user by place based ///
    public function getUsers($place)
    {
        $users = User::where('place', $place)
            ->with([
                'payments' => function ($query) {
                    $query->latest('date')->first();
                }
            ])
            ->get();

        $users = $users->map(function ($user) {
            $user->latest_payment_date = $user->payments->isNotEmpty() ? $user->payments->first()->date : 'No Payments';
            return $user;
        });

        return response()->json($users);
    }


    public function getUserDetails($user_id)
    {
        $user = User::select('address', 'mobile')->findOrFail($user_id);
        return response()->json($user);
    }


    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'amount' => 'required|numeric|min:1',
    //         'date' => 'required|date',
    //     ]);

    //     // Save payment from Admin
    //     Payment::create([
    //         'user_id' => $request->user_id,
    //         'admin_id' => Auth::guard('admin')->id(),
    //         'collector_id' => null,
    //         'amount' => $request->amount,
    //         'date' => $request->date,
    //     ]);

    //     // Get user details
    //     $user = User::findOrFail($request->user_id);
    //     $mobile = $user->mobile;
    //     $username = $user->name;
    //     $payment_mode = $user->payment_mode;
    //     $amount = number_format($request->amount, 2);
    //     $date = Carbon::parse($request->date)->format('d-m-Y');

    //     // Prepare payload
    //     $apiPayload = [
    //         "senderId" => "OMSEWA",
    //         "is_Unicode" => false,
    //         "is_Flash" => false,
    //         "dataCoding" => 0,
    //         "message" => "Dear $username,\nDonation of Rs $amount Received on Date: $date.\n\nThank you for help Om Mahadev Kawad Seva Dal Chandigarh wale\n\nSewa done by Ngo\nBhandara Seva outside chandigarh hospital Pgi,  Kedarnath Bhandara, Gareeb Kanya Vivah, Gau Seva, shiv Puran Katha\nHar Har Mahadev",
    //         "mobileNumbers" => "91" . $mobile,
    //         "apiKey" => "+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=",
    //         "clientId" => "75552a39-2a2b-4dcb-9663-fc4938581b25",
    //         "parameters" => [[$username, $amount, $date]]
    //     ];

    //     // Send SMS //
    //     try {
    //         $response = Http::withHeaders([
    //             'Content-Type' => 'application/json',
    //             'Accept' => 'application/json',
    //         ])->post('http://103.153.58.130/api/v2/SendSMS', $apiPayload);

    //         if (!$response->successful()) {
    //             \Log::error('Admin SMS API failed', ['response' => $response->body()]);
    //         }
    //     } catch (\Exception $e) {
    //         \Log::error('Admin SMS API exception', ['error' => $e->getMessage()]);
    //     }

    //     return redirect()->back()->with('success', "Dear $username, Donation of Rs $amount Received on Date: $date. Thank you for help Om Mahadev Kawad Seva Dal Chandigarh wale.");
    // }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'amount' => 'required|numeric|min:1',
    //         'date' => 'required|date',
    //         'payment_mode' => 'required|in:cash,account',
    //     ]);

    //     // Get user details first
    //     $user = User::findOrFail($request->user_id);
    //     $username = $user->name;
    //     $userplace = $user->place;

    //     // Save payment with additional info
    //     Payment::create([
    //         'user_id' => $user->id,
    //         'user_name' => $username,
    //         'user_place' => $userplace,
    //         'admin_id' => Auth::guard('admin')->id(),
    //         'collector_id' => null,
    //         'amount' => $request->amount,
    //         'date' => $request->date,
    //         'payment_mode' => $request->payment_mode,
    //     ]);

    //     // Prepare SMS
    //     $mobile = $user->mobile;
    //     $payment_mode = $request->payment_mode;
    //     $amount = number_format($request->amount, 2);
    //     $date = Carbon::parse($request->date)->format('d-m-Y');

    //     $apiPayload = [
    //         "senderId" => "OMSEWA",
    //         "is_Unicode" => false,
    //         "is_Flash" => false,
    //         "dataCoding" => 0,
    //         "message" => "Dear $username from $userplace,\nDonation of Rs $amount Received on Date: $date. Payment Mode: $payment_mode\n\nThank you for help Om Mahadev Kawad Seva Dal Chandigarh wale\n\nSewa done by Ngo\nBhandara Seva outside Chandigarh hospital Pgi,  Kedarnath Bhandara, Gareeb Kanya Vivah, Gau Seva, Shiv Puran Katha\nHar Har Mahadev",
    //         "mobileNumbers" => "91" . $mobile,
    //         "apiKey" => "+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=",
    //         "clientId" => "75552a39-2a2b-4dcb-9663-fc4938581b25",
    //         "parameters" => [[$username, $amount, $date]]
    //     ];

    //     // Send SMS
    //     try {
    //         $response = Http::withHeaders([
    //             'Content-Type' => 'application/json',
    //             'Accept' => 'application/json',
    //         ])->post('http://103.153.58.130/api/v2/SendSMS', $apiPayload);

    //         if (!$response->successful()) {
    //             \Log::error('Admin SMS API failed!', ['response' => $response->body()]);
    //         }
    //     } catch (\Exception $e) {
    //         \Log::error('Admin SMS API Exception!', ['error' => $e->getMessage()]);
    //     }

    //     return redirect()
    //         ->back()
    //         ->with('success', "Dear $username from $userplace, Donation of Rs $amount Received on Date: $date. Thank you for help Om Mahadev Kawad Seva Dal Chandigarh wale.");
    // }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'payment_mode' => 'required|in:cash,account',
        ]);

        // Get user details first
        $user = User::findOrFail($request->user_id);
        $username = $user->name;
        $userplace = $user->place;

        // Save payment with additional info
        Payment::create([
            'user_id' => $user->id,
            'user_name' => $username,
            'user_place' => $userplace,
            'admin_id' => Auth::guard('admin')->id(),
            'collector_id' => null,
            'amount' => $request->amount,
            'date' => $request->date,
            'payment_mode' => $request->payment_mode,
        ]);

        // Check SMS Balance first
        $smsBalance = 0.0;
        try {
            $balanceResponse = Http::get('http://103.153.58.130/api/v2/Balance', [
                'ApiKey' => '+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=',
                'ClientId' => '75552a39-2a2b-4dcb-9663-fc4938581b25'
            ]);

            if ($balanceResponse->successful() && $balanceResponse->json('ErrorCode') == 0) {
                $creditsString = $balanceResponse->json('Data')[0]['Credits'] ?? '';
                $smsBalance = (float) str_replace('Credit', '', $creditsString);
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching SMS balance', ['error' => $e->getMessage()]);
        }

        // Prepare SMS
        $mobile = $user->mobile;
        $payment_mode = $request->payment_mode;
        $amount = number_format($request->amount, 2);
        $date = Carbon::parse($request->date)->format('d-m-Y');

        $smsMessage = "Dear $username from $userplace,\nDonation of Rs $amount Received on Date: $date. Payment Mode: $payment_mode\n\nThank you for help Om Mahadev Kawad Seva Dal Chandigarh wale\n\nSewa done by Ngo\nBhandara Seva outside Chandigarh hospital Pgi,  Kedarnath Bhandara, Gareeb Kanya Vivah, Gau Seva, Shiv Puran Katha\nHar Har Mahadev";

        $smsSent = false;

        // Send SMS only if balance is > 0
        if ($smsBalance > 0) {
            try {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])->post('http://103.153.58.130/api/v2/SendSMS', [
                            "senderId" => "OMSEWA",
                            "is_Unicode" => false,
                            "is_Flash" => false,
                            "dataCoding" => 0,
                            "message" => $smsMessage,
                            "mobileNumbers" => "91" . $mobile,
                            "apiKey" => "+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=",
                            "clientId" => "75552a39-2a2b-4dcb-9663-fc4938581b25",
                            "parameters" => [[$username, $amount, $date]]
                        ]);

                $smsSent = $response->successful();
            } catch (\Exception $e) {
                \Log::error('Admin SMS API Exception!', ['error' => $e->getMessage()]);
            }
        }

        // Final redirect with appropriate message
        if ($smsBalance <= 0) {
            return redirect()->back()->with([
                'success' => "Donation recorded successfully for $username from $userplace.",
                'warning' => "Your SMS balance is 0.0, SMS not sent, but your donation entry is successful."
            ]);
        } elseif (!$smsSent) {
            return redirect()->back()->with([
                'success' => "Donation recorded successfully for $username from $userplace.",
                'warning' => "Donation saved but SMS sending failed."
            ]);
        }

        return redirect()->back()->with('success', "Donation recorded successfully and SMS sent to $username.");
    }


    public function exportPDF(Request $request)
    {
        $query = Payment::with(['user', 'collector', 'admin']);

        if ($request->filled('name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
        }

        if ($request->filled('place')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('place', 'like', '%' . $request->place . '%');
            });
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        $donations = $query->get();

        $pdf = Pdf::loadView('exports.donations-pdf', compact('donations'));

        return $pdf->download('donations.pdf');
    }
    public function exportTodayPDF(Request $request)
    {
        $today = Carbon::today();

        $donations = Payment::with(['user', 'collector', 'admin'])
            ->whereDate('date', $today)
            ->get();

        $pdf = Pdf::loadView('exports.donations-pdf', compact('donations'));
        return $pdf->download('today_donations_report.pdf');
    }

    public function downloadUserDonations(Request $request, User $user)
    {
        $from = $request->input('from_date');
        $to = $request->input('to_date');

        // If no date provided, default to all user donations
        $donations = Payment::with(['user', 'collector', 'admin'])
            ->where('user_id', $user->id)
            ->when($from, fn($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn($q) => $q->whereDate('date', '<=', $to))
            ->orderBy('date', 'asc')
            ->get();

        $pdf = Pdf::loadView('exports.user-donations-pdf', [
            'donations' => $donations,
            'user' => $user,
            'from' => $from,
            'to' => $to,
        ]);

        return $pdf->download("Donations_Report_{$user->name}.pdf");
    }
}
