<?php

namespace App\Http\Controllers\Collector;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class CollectorDashboardController extends Controller
{
public function index()
{
    $collector = Auth::guard('collector')->user();
    $places = User::select('place')->distinct()->pluck('place');

    return view('collector.dashboard', compact('collector', 'places'));
}

}
