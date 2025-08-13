<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;


class SmsController extends Controller
{

// /**
//  *  openapi: 3.0.0

//  * @OA\Post(
//  *     path="/send-sms",
//  *     summary="Send SMS using Sender ID",
//  *     tags={"SMS"},
//  *     @OA\RequestBody(
//  *         required=true,
//  *         @OA\JsonContent(
//  *             required={"to", "message", "sender_id", "api_key"},
//  *             @OA\Property(property="to", type="string", example="918888888888"),
//  *             @OA\Property(property="message", type="string", example="Hello! This is a test message."),
//  *             @OA\Property(property="sender_id", type="string", example="MYBRAND"),
//  *             @OA\Property(property="api_key", type="string", example="+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=")
//  *         )
//  *     ),
//  *     @OA\Response(
//  *         response=200,
//  *         description="SMS sent successfully"
//  *     ),
//  *     @OA\Response(
//  *         response=400,
//  *         description="Invalid request"
//  *     )
//  * )
//  */
// public function sendSms(Request $request)
// {
//     $response = Http::withHeaders([
//         'Content-Type' => 'application/json',
//         'authkey' => $request->api_key,
//     ])->post('https://api.msg91.com/api/v2/sendsms', [
//         'sender' => $request->sender_id,
//         'route' => '4',
//         'country' => '91',
//         'sms' => [
//             [
//                 'message' => $request->message,
//                 'to' => [$request->to]
//             ]
//         ]
//     ]);

//     return response()->json($response->json());
// }


// /**
//      * @OA\Post(
//      *     path="/send-sms",
//      *     summary="Send SMS using Sender ID",
//      *     tags={"SMS"},
//      *     @OA\RequestBody(
//      *         required=true,
//      *         @OA\JsonContent(
//      *             required={"to","message","sender_id","api_key"},
//      *             @OA\Property(property="to", type="string", example="918888888888"),
//      *             @OA\Property(property="message", type="string", example="Hello! This is a test message."),
//      *             @OA\Property(property="sender_id", type="string", example="MYBRAND"),
//      *             @OA\Property(property="api_key", type="string", example="+3a/LDFc7wDs/MF9klEG0XqN9iCmKfkPBnSj1MFfMY4=")
//      *         )
//      *     ),
//      *     @OA\Response(response=200, description="SMS sent successfully"),
//      *     @OA\Response(response=400, description="Invalid request")
//      * )
//      */
//     // public function sendSms(Request $request)
//     // {
//     //     $response = Http::withHeaders([
//     //         'Content-Type' => 'application/json',
//     //         'authkey' => $request->api_key,
//     //     ])->post('https://api.msg91.com/api/v2/sendsms', [
//     //         'sender' => $request->sender_id,
//     //         'route' => '4',
//     //         'country' => '91',
//     //         'sms' => [
//     //             [
//     //                 'message' => $request->message,
//     //                 'to' => [$request->to]
//     //             ]
//     //         ]
//     //     ]);

//     //     return response()->json($response->json());
//     // }
// public function sendSms(Request $request)
// {
//     try {
//         $response = Http::withOptions([
//             'verify' => false // ⚠️ Only for local/dev environment
//         ])->withHeaders([
//             'Content-Type' => 'application/json',
//             'authkey' => $request->api_key,
//         ])->post('https://api.msg91.com/api/v2/sendsms', [
//             'sender' => $request->sender_id,
//             'route' => '4',
//             'country' => '91',
//             'sms' => [
//                 [
//                     'message' => $request->message,
//                     'to' => [$request->to]
//                 ]
//             ]
//         ]);

//         return response()->json($response->json());
//     } catch (\Exception $e) {
//         return response()->json([
//             'error' => 'Failed to send SMS',
//             'details' => $e->getMessage(),
//         ], 500);
//     }
// }.

/**
 * @OA\Post(
 *     path="/api/send-sms",
 *     summary="Send SMS using Sender ID",
 *     description="Simulates sending an SMS. This is only documented using Swagger.",
 *     tags={"SMS"},
 *     operationId="sendSms",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"to", "message", "sender_id", "api_key"},
 *             @OA\Property(property="to", type="string", example="+919876543210", description="Recipient mobile number"),
 *             @OA\Property(property="message", type="string", example="Hello! This is a test SMS."),
 *             @OA\Property(property="sender_id", type="string", example="OMSEWA", description="Sender ID"),
 *             @OA\Property(property="api_key", type="string", example="api_key_value_here", description="API key for auth")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="SMS sent successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="type", type="string", example="success"),
 *             @OA\Property(property="message", type="string", example="Message sent successfully."),
 *             @OA\Property(property="message_id", type="string", example="abc123xyz")
 *         )
 *     ),
 *     @OA\Response(
 *         response=400,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Validation failed"),
 *             @OA\Property(property="details", type="object", example={"to": "The to field is required."})
 *         )
 *     ),
 *     
 *     @OA\Response(
 *         response=500,
 *         description="Internal server error",
 *         @OA\JsonContent(
 *             @OA\Property(property="error", type="string", example="Failed to send SMS"),
 *             @OA\Property(property="details", type="string", example="Server encountered an unexpected error.")
 *         )
 *     )
 * )
 */


public function sendSms(Request $request)
{
    $request->validate([
        'to' => 'required|string',
        'message' => 'required|string',
        'sender_id' => 'required|string',
        'api_key' => 'required|string',
    ]);

    try {
        $response = Http::withOptions([
            'verify' => true, // ⚠️ Use only in local/dev
        ])->withHeaders([
            'Content-Type' => 'application/json',
            'authkey' => $request->api_key,
        ])->post('http://103.153.58.130/api/v2/SendSMS', [
            'sender' => $request->sender_id,
            'route' => '4',
            'country' => '91',
            'sms' => [
                [
                    'message' => $request->message,
                    'to' => [$request->to]
                ]
            ]
        ]);

        return response()->json($response->json());
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to send SMS',
            'details' => $e->getMessage(),
        ], 500);
    }
}


public function getSmsBalance(Request $request)
{
    $request->validate([
        'api_key' => 'required|string',
    ]);

    try {
        // Make API call just like sendSms()
        $response = Http::withOptions([
            'verify' => true,
        ])->withHeaders([
            'Content-Type' => 'application/json',
            'authkey' => $request->api_key,
        ])->get('http://103.153.58.130/api/v2/balance');

        // Return the API's JSON response
        return response()->json($response->json());
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to check balance',
            'details' => $e->getMessage(),
        ], 500);
    }
}



    public static function SMS($mobile, $message)
    {
        Log::info("SMS to {$mobile}: {$message}");

        // If needed, integrate real SMS gateway here
        return true;
    }



}