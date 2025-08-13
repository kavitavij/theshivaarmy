<?php

namespace App\Http\Controllers\Collector;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Payment;
use Auth;
use OpenApi\Annotations as OA;
use Illuminate\Support\Facades\Http; // For HTTP client
use Carbon\Carbon;
use App\Http\Controllers\SmsController;


class DonationController extends Controller
{

    public function index()
    {
        $places = User::select('place')->distinct()->pluck('place');
        return view('collector.donation-form', compact('places'));
    }

    public function getUserDetails($user_id)
    {
        $user = User::select('address', 'mobile')->findOrFail($user_id);
        return response()->json($user);
    }


    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'payment_mode' => 'required|in:cash,account',
        ]);
        // Get user details
        $user = User::findOrFail($request->user_id);
        $username = $user->name;
        $userplace = $user->place;
        $mobile = $user->mobile;
        $username = $user->name;
        $payment_mode = $request->payment_mode;
        $amount = number_format($request->amount, 2);
        $date = Carbon::parse($request->date)->format('d-m-Y');

        // Save payment from Admin
        Payment::create([
            'user_id' => $request->user_id,
            'user_name' => $username,
            'user_place' => $userplace,
            'collector_id' => Auth::guard('collector')->id(),
            'admin_id' => null,
            'amount' => $request->amount,
            'date' => $request->date,
            'payment_mode' => $request->payment_mode,
        ]);
        // Prepare payload for SMS
        $apiPayload = [
            "senderId" => "OMSEWA",
            "is_Unicode" => false,
            "is_Flash" => false,
            "dataCoding" => 0,
            "message" => "Dear $username,\nDonation of Rs $amount Received on Date: $date. Payment Mode: $payment_mode\n\nThank you for help Om Mahadev Kawad Seva Dal Chandigarh wale\n\nSewa done by Ngo\nBhandara Seva outside chandigarh hospital Pgi,  Kedarnath Bhandara, Gareeb Kanya Vivah, Gau Seva, shiv Puran Katha\nHar Har Mahadev",
            "mobileNumbers" => "91" . $mobile,
            "apiKey" => "+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=",
            "clientId" => "75552a39-2a2b-4dcb-9663-fc4938581b25",
            "parameters" => [[$username, $amount, $date]]
        ];

        // Send SMS
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post('http://103.153.58.130/api/v2/SendSMS', $apiPayload);

            if (!$response->successful()) {
                \Log::error('Admin SMS API failed!', ['response' => $response->body()]);
            }
        } catch (\Exception $e) {
            \Log::error('Admin SMS API Exception!', ['error' => $e->getMessage()]);
        }

        return redirect()->back()
            ->with('success', "Dear $username, Donation of Rs $amount Received on Date: $date. Thank you for help Om Mahadev Kawad Seva Dal Chandigarh wale.");
    }

    // public function store(Request $request)
// {
//     $request->validate([
//         'user_id' => 'required|exists:users,id',
//         'amount' => 'required|numeric|min:1',
//         'date' => 'required|date',
//     ]);

    //     // Store payment
//     Payment::create([
//         'user_id' => $request->user_id,
//         'collector_id' => Auth::guard('collector')->id(),
//         'admin_id' => null,
//         'amount' => $request->amount,
//         'date' => $request->date,
//     ]);

    //     // Get user details
//     $user = User::findOrFail($request->user_id);
//     $mobile = $user->mobile;
//     $username = $user->name;
//     $amount = number_format($request->amount, 2);
//     $date = Carbon::parse($request->date)->format('d-m-Y');

    //     // Prepare API body
//     $apiPayload = [
//         "senderId" => "OMSEWA",
//         "is_Unicode" => false,
//         "is_Flash" => false,
//         "dataCoding" => 0,
//         "message" => "Dear $username,\nDonation of Rs $amount Received on Date: $date.\n\nThank you for help Om Mahadeve Kawad Seva Dal Chandigarh vale\n\nSewa done by Ngo\nBhandara Seva outside chandigarh hospital Pgi,  Kedarnath Bhandara, Gareeb Kanya Vivah, Gau Seva, shiv Puran Katha\nHar Har Mahadev",
//         "mobileNumbers" => "91" . $mobile,
//         "apiKey" => "+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=",
//         "clientId" => "75552a39-2a2b-4dcb-9663-fc4938581b25",
//         "parameters" => [
//             [$username, $amount, $date]
//         ]
//     ];

    //     // Send SMS using external API
//     try {
//         $response = Http::withHeaders([
//             'Content-Type' => 'application/json',
//             'Accept' => 'application/json',
//         ])->post('http://103.153.58.130/api/v2/SendSMS', $apiPayload);

    //         // Optional: Log response or check status
//         if (!$response->successful()) {
//             \Log::error('SMS API failed', ['response' => $response->body()]);
//         }
//     } catch (\Exception $e) {
//         \Log::error('SMS API exception', ['error' => $e->getMessage()]);
//     }

    //     return redirect()->back()->with('success', "Dear $username, Donation of Rs $amount Received on Date: $date. Thank you for help Om Mahadeve Kawad Seva Dal Chandigarh vale.");
// }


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


}
