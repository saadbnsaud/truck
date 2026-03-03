<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
use App\Models\Trip;
use App\Models\AccountMovement;
use App\Models\DriverMonthlyExpense;
use App\Models\OpeningBalance;

use Carbon\Carbon;

class FinancialController extends Controller
{
    public function index()
    {
        // 1. الرصيد الافتتاحي
         $openingBalance = AccountMovement::where('type', 'opening')->latest()->first();

        $openingAmount = $openingBalance ? $openingBalance->amount : 0;

        // 2. رواتب الموظفين (صرف / مدفوع)
        $salaries = Salary::with('user')
            ->where('status', 'paid')
            ->get();
        $totalSalaries = $salaries->sum('amount');

        // 3. دخل الرحلات
        $trips = Trip::all();
        $totalTripsIncome = $trips->sum('total_amount');

 

        // 5. العهد على السائقين
        $driverAdvances = \DB::table('driver_monthly_expenses')
            ->selectRaw('COUNT(*) as records_count, SUM(total_due) as total_amount')
            ->first();

        $totalDriverAdvances = $driverAdvances->total_amount ?? 0;

        // 6. حساب الرصيد النهائي
        $finalBalance = $openingAmount + $totalTripsIncome - ($totalSalaries  + $totalDriverAdvances);


        return view('reports.financial_report', compact(
            'openingAmount',
            'salaries',
            'totalSalaries',
            'trips',
            'totalTripsIncome',
            'driverAdvances',
            'totalDriverAdvances',
            'finalBalance'
        ));

    }
}
