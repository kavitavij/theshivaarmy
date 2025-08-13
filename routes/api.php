<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SmsController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and assigned the "api"
| middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// Route::get('/test', function () {
//     return response()->json(['message' => 'API working!']);
// });

Route::prefix('api')->group(function () {
Route::post('/send-sms', [SmsController::class, 'sendSms']);
Route::post('/check-sms-balance', [SmsController::class, 'getSmsBalance']);

});


