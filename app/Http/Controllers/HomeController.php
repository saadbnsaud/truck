<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\invoices;
use App\Http\Controllers\Auth;
use App\Models\Trip;
use Carbon\Carbon;
use App\Models\Truck;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
public function index()
{
    // رحلات
    $todayTrips = Trip::whereDate('trip_date', today())->count();
    $weekTrips = Trip::whereBetween('trip_date', [
        Carbon::now()->startOfWeek(),
        Carbon::now()->endOfWeek(),
    ])->count();
    $monthTrips = Trip::whereMonth('trip_date', now()->month)
                      ->whereYear('trip_date', now()->year)
                      ->count();

    // نسبة استخدام الشاحنات
    $totalTrucks = Truck::count();
    $usedTrucks = Trip::whereMonth('trip_date', now()->month)
                      ->whereYear('trip_date', now()->year)
                      ->distinct('truck_id')
                      ->pluck('truck_id')
                      ->count();

    $truckUsagePercentage = $totalTrucks > 0
        ? round(($usedTrucks / $totalTrucks) * 100, 1)
        : 0;

    return view('home', compact(
        'todayTrips',
        'weekTrips',
        'monthTrips',
        'truckUsagePercentage',
        'usedTrucks',
        'totalTrucks'
    ));
}
}
