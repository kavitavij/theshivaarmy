<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\Collector;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class AdminDashboardController extends Controller
{
    // public function index()
    // {
    //     $totalCollection = Payment::sum('amount');
    //     $todayCollection = Payment::whereDate('created_at', now()->toDateString())->sum('amount');
    //     $totalCollectors = Collector::count();
    //     $totalUsers = User::count();

    //     $dailyCollections = Payment::selectRaw('SUM(amount) as total, DATE(created_at) as date')
    //         ->whereDate('created_at', '>=', now()->subDays(6))
    //         ->groupBy(\DB::raw('DATE(created_at)'))
    //         ->orderBy('date')
    //         ->pluck('total', 'date')
    //         ->toArray();

    //     $chartLabels = [];
    //     $chartData = [];

    //     for ($i = 6; $i >= 0; $i--) {
    //         $date = now()->subDays($i)->toDateString();
    //         $chartLabels[] = $date;
    //         $chartData[] = isset($dailyCollections[$date]) ? (float) $dailyCollections[$date] : 0;
    //     }


    //     $recentActivities = Payment::with('user')
    //         ->latest()
    //         ->take(5)
    //         ->get();

    //     return view('auth.dashboard', compact(
    //         'totalCollection',
    //         'todayCollection',
    //         'totalCollectors',
    //         'totalUsers',
    //         'chartLabels',
    //         'chartData',
    //         'recentActivities'
    //     ));
    // }
    public function index()
    {
        $totalCollection = Payment::sum('amount');
        $todayCollection = Payment::whereDate('created_at', now()->toDateString())->sum('amount');
        $totalCollectors = Collector::count();
        $totalUsers = User::count();

        $dailyCollections = Payment::selectRaw('SUM(amount) as total, DATE(created_at) as date')
            ->whereDate('created_at', '>=', now()->subDays(6))
            ->groupBy(\DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $chartLabels[] = $date;
            $chartData[] = isset($dailyCollections[$date]) ? (float) $dailyCollections[$date] : 0;
        }

        $recentActivities = Payment::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Fetch SMS balance using query params
        $smsBalance = null;
        try {
            $apiKey = urlencode(env('SMS_API_KEY'));
            $clientId = env('SMS_CLIENT_ID');

            $url = "http://103.153.58.130/api/v2/Balance?ApiKey={$apiKey}&ClientId={$clientId}";

            $response = Http::get($url);

            if ($response->successful() && $response->json('ErrorCode') == 0) {
                $creditsString = $response->json('Data')[0]['Credits'] ?? '';
                $smsBalance = str_replace('Credit', '', $creditsString);
            } else {
                $smsBalance = 'Unable to fetch balance';
            }
        } catch (\Exception $e) {
            $smsBalance = 'Error fetching balance: ' . $e->getMessage();
        }

        return view('auth.dashboard', compact(
            'totalCollection',
            'todayCollection',
            'totalCollectors',
            'totalUsers',
            'chartLabels',
            'chartData',
            'recentActivities',
            'smsBalance'
        ));
    }

}
