<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truck;
use App\Models\Trip;
use App\Models\WarehouseTransaction;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * تقرير الشاحنات مع الرحلات المصنفة حسب التاريخ والشركة والسائق
     */
    public function truckReport(Request $request)
    {
        // التواريخ: من المستخدم أو افتراضياً الشهر الحالي
        $startDate = $request->start_date ? Carbon::parse($request->start_date) : Carbon::now()->startOfMonth();
        $endDate   = $request->end_date ? Carbon::parse($request->end_date) : Carbon::now()->endOfMonth();

        // جلب كل الشاحنات مع الرحلات والفلاتر الاختيارية
        $trucks = Truck::with(['trips' => function ($query) use ($startDate, $endDate, $request) {
            $query->whereBetween('trip_date', [$startDate, $endDate])
                  ->with('expenses', 'company', 'driver');

            if ($request->company_id) {
                $query->where('company_id', $request->company_id);
            }
            if ($request->driver_id) {
                $query->where('driver_id', $request->driver_id);
            }
        }])->get();

        // حساب المصاريف وصافي الربح لكل رحلة
        foreach ($trucks as $truck) {
            foreach ($truck->trips as $trip) {
                $trip->totalExpenses = $trip->expenses->sum('amount');
                $trip->netAmount = $trip->total_amount - $trip->totalExpenses;
            }
        }

        return view('reports.trucks', compact('trucks', 'startDate', 'endDate'));
    }

    /**
     * تقرير الرحلات (صفحة مستقبلية يمكن تخصيصها)
     */
    public function trips()
    {
        return view('reports.trips');
    }

    /**
     * تقرير حركات المخزن
     */
    public function warehouseReport()
    {
        $transactions = WarehouseTransaction::with('item', 'truck')->get();
        return view('reports.warehouse', compact('transactions'));
    }
}
