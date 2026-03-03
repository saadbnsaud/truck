<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverMonthlyExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


 


class DriverMonthlyExpenseController extends Controller
{
    // عرض جميع المصاريف الشهرية
    public function index()
    {
        $expenses = DriverMonthlyExpense::with('driver')->latest()->get();
    return redirect()->route('driver-expenses.summary');    }

    // صفحة إضافة جديد
    public function create()
    {
        $drivers = Driver::all();
        return view('driver_expenses.create', compact('drivers'));
    }

    // تخزين سجل جديد
public function store(Request $request)
{
    $request->validate([
        'driver_id'      => 'required|exists:drivers,id',
        'year'           => 'required|integer',
        'month'          => 'required|integer|min:1|max:12',
        'bonus_per_trip' => 'required|numeric',
        'allowance'      => 'required|numeric|min:0',
        'fixed_expense'  => 'nullable|numeric',
    ]);

    // التحقق من وجود سجل مسبق لنفس السائق والشهر/السنة
    $exists = DriverMonthlyExpense::where('driver_id', $request->driver_id)
        ->where('month', $request->month)
        ->where('year', $request->year)
        ->exists();

    if ($exists) {
        return redirect()->back()->withErrors(['يوجد بالفعل سجل لهذا السائق في هذا الشهر.'])->withInput();
    }

    // نحسب عدد الرحلات الفعلي من جدول الرحلات
    $tripCount = \App\Models\Trip::where('driver_id', $request->driver_id)
        ->whereMonth('trip_date', $request->month)
        ->whereYear('trip_date', $request->year)
        ->count();

    $bonus = $tripCount * $request->bonus_per_trip;
    $allowance = $request->allowance;
    $total_due = $bonus - $allowance;

    DriverMonthlyExpense::create([
        'driver_id'      => $request->driver_id,
        'year'           => $request->year,
        'month'          => $request->month,
        'fixed_expense'  => $request->fixed_expense ?? 0,
        'bonus_per_trip' => $request->bonus_per_trip,
        'total_trips'    => $tripCount,
        'allowance'      => $allowance,
        'total_due'      => $total_due,
    ]);

    return redirect()->route('driver-expenses.index')->with('success', 'تمت إضافة المصاريف الشهرية بنجاح');
}



public function summary(Request $request)
{

    $month = $request->input('month', now()->month);
    $year  = $request->input('year', now()->year);
    $driverName = $request->input('driver_name'); // ← هنا

    // ✅ نجيب السائقين مع الرحلات حسب الشهر والسنة
    $driversQuery = Driver::with(['trips' => function ($q) use ($month, $year) {
        $q->whereMonth('trip_date', $month)
          ->whereYear('trip_date', $year);
    }]);

    // ✅ فلترة باسم السائق (جزئية)
    if ($driverName) {
        $driversQuery->where('name', 'like', '%' . $driverName . '%');
    }

    $drivers = $driversQuery->get();

    $month = $request->input('month', now()->month);
    $year  = $request->input('year', now()->year);

 

    $report = [];

    foreach ($drivers as $driver) {
        $tripsCount = $driver->trips->count();
        $bonus = $tripsCount * 200;

        $expense = DriverMonthlyExpense::where('driver_id', $driver->id)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        $allowance  = $expense ? $expense->allowance : 0;
        $final      = $bonus - $allowance;
        $settledAt  = $expense ? $expense->settled_at : null;

        // ✅ اسم المستخدم الذي قام بالتسوية
        $settledBy = null;
        if ($expense && $expense->settled_by) {
            $user = \App\Models\User::find($expense->settled_by);
            $settledBy = $user ? $user->name : 'غير معروف';
        }

        $report[] = [
            'driver_id'   => $driver->id,
            'driver'      => $driver->name,
            'trips'       => $tripsCount,
            'bonus'       => $bonus,
            'allowance'   => $allowance,
            'final'       => $final,
            'settled_at'  => $settledAt,
            'settled_by'  => $settledBy,
        ];
    }

    return view('driver_expenses.summary', compact('report', 'month', 'year'));
}



 

public function settleForm(Request $request)
{
     $request->validate([
        'driver_id' => 'required|exists:drivers,id',
        'month'     => 'required|integer|min:1|max:12',
        'year'      => 'required|integer',
    ]);

    $driver = Driver::findOrFail($request->driver_id);
    $month  = $request->month;
    $year   = $request->year;

    $tripCount = $driver->trips()
        ->whereMonth('trip_date', $month)
        ->whereYear('trip_date', $year)
        ->count();

    $expense = DriverMonthlyExpense::where('driver_id', $driver->id)
        ->where('month', $month)
        ->where('year', $year)
        ->first();

    if (!$expense) {
        return redirect()->back()->withErrors(['لا يوجد سجل عهدة لهذا السائق.']);
    }

    $bonus = $tripCount * $expense->bonus_per_trip;
    $final = $bonus - $expense->allowance;

    return view('driver_expenses.settle_form', [
        'driver'     => $driver,
        'tripCount'  => $tripCount,
        'bonus'      => $bonus,
        'allowance'  => $expense->allowance,
        'final'      => $final,
        'expense_id' => $expense->id,
        'month'      => $month,
        'year'       => $year,
    ]);
}
public function settleFinal(Request $request)
{
    $request->validate([
        'expense_id' => 'required|exists:driver_monthly_expenses,id',
    ]);

    $expense = DriverMonthlyExpense::findOrFail($request->expense_id);
    $driver = $expense->driver;

    // ✅ نحسب عدد الرحلات من جديد
    $tripCount = $driver->trips()
        ->whereMonth('trip_date', $expense->month)
        ->whereYear('trip_date', $expense->year)
        ->count();

    // ✅ نحسب المستحق الفعلي من جديد
    $bonus = $tripCount * $expense->bonus_per_trip;
    $final_due = $bonus - $expense->allowance;

    // ✅ تحقق من كونه غير مدين
    if ($final_due < 0) {
        return response()->json(['errors' => ['لا يمكن التسوية لأن السائق مدين.']], 422);
    }

    // ✅ حد تحقق إنه ما تمت التسوية سابقاً
    if ($expense->settled_at) {
        return response()->json(['errors' => ['تمت التسوية مسبقاً.']], 422);
    }

    $expense->update([
        'settled_at' => now(),
         'settled_by' => Auth::id(),
        'total_trips' => $tripCount,
        'total_due'   => $final_due,
    ]);

    return response()->json(['success' => 'تمت المخالصة مع السائق بنجاح ✅']);
}

public function yearlySummary(Request $request)
{
    $year = $request->input('year', now()->year);

    $drivers = Driver::all();

    $months = [
        1 => 'يناير',
        2 => 'فبراير',
        3 => 'مارس',
        4 => 'أبريل',
        5 => 'مايو',
        6 => 'يونيو',
        7 => 'يوليو',
        8 => 'أغسطس',
        9 => 'سبتمبر',
        10 => 'أكتوبر',
        11 => 'نوفمبر',
        12 => 'ديسمبر',
    ];

    $report = [];

    foreach ($drivers as $driver) {
        $monthlyData = [];
        $totalTrips = 0;
        $totalBonus = 0;
        $totalAllowance = 0;
        $cumulativeBalance = 0;

        for ($month = 1; $month <= 12; $month++) {
            // جلب عدد الرحلات الفعلي من جدول الرحلات
            $trips = \App\Models\Trip::where('driver_id', $driver->id)
                ->whereMonth('trip_date', $month)
                ->whereYear('trip_date', $year)
                ->count();

            // جلب سجل العهدة إذا موجود
            $expense = DriverMonthlyExpense::where('driver_id', $driver->id)
                ->where('month', $month)
                ->where('year', $year)
                ->first();

            $bonus_per_trip = $expense->bonus_per_trip ?? 200;
            $bonus = $bonus_per_trip * $trips;
            $allowance = $expense->allowance ?? 0;
            $final = $bonus - $allowance;

            $cumulativeBalance += $final;

            $monthlyData[$months[$month]] = [
                'trips' => $trips,
                'bonus' => $bonus,
                'allowance' => $allowance,
                'final' => $final,
                'cumulative' => $cumulativeBalance,
            ];

            $totalTrips += $trips;
            $totalBonus += $bonus;
            $totalAllowance += $allowance;
        }

$report[] = [
    'driver_id'       => $driver->id, // ✅ أضف هذا السطر
    'driver'          => $driver->name,
    'monthly'         => $monthlyData,
    'total_trips'     => $totalTrips,
    'total_bonus'     => $totalBonus,
    'total_allowance' => $totalAllowance,
    'final'           => $totalBonus - $totalAllowance,
];

    }

    return view('driver_expenses.yearly_summary', compact('report', 'year'));
}
public function finalSettlement(Request $request)
{
    $year = $request->input('year', now()->year);
    $driverId = $request->input('driver_id');

    if (!$driverId) {
        return redirect()->route('driver-expenses.yearly-summary', ['year' => $year])
            ->with('error', 'لم يتم تحديد السائق');
    }

    $driver = Driver::find($driverId);
    if (!$driver) {
        return redirect()->route('driver-expenses.yearly-summary', ['year' => $year])
            ->with('error', 'السائق غير موجود');
    }

    $totalBonus = 0;
    $totalAllowance = 0;

    for ($month = 1; $month <= 12; $month++) {
        $expense = DriverMonthlyExpense::where('driver_id', $driverId)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        if ($expense) {
            $trips = $expense->total_trips ?? 0;
            $bonus = ($expense->bonus_per_trip ?? 200) * $trips;
            $allowance = $expense->allowance ?? 0;

            $totalBonus += $bonus;
            $totalAllowance += $allowance;
        }
    }

    $totalFinal = $totalBonus - $totalAllowance;

    return view('driver_expenses.final_settlement', compact('year', 'driver', 'totalFinal'));
}






public function show($id)
{
    // ممكن مستقبلاً تحط تفاصيل المصروف الواحد
    return redirect()->route('driver-expenses.index');
}


}
