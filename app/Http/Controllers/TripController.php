<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Truck;
use App\Models\Driver;
use App\Models\RentalCompany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\AccountMovement;


class TripController extends Controller
{
    // عرض كل الرحلات
    public function index()
    {
        $trips = Trip::with(['truck', 'driver', 'company'])->latest()->get();
        return view('trips.index', compact('trips'));
    }

    // صفحة إنشاء رحلة جديدة
public function create()
{
    $trucks = Truck::all();
    $drivers = Driver::all();
    $companies = RentalCompany::all();

    return view('trips.create', compact('trucks', 'drivers', 'companies'));
}

    // تخزين رحلة جديدة
public function store(Request $request)
{
    $validated = $request->validate([
        'truck_id' => 'required|exists:trucks,id',
        'driver_id' => 'required|exists:drivers,id',
        'company_id' => 'nullable|exists:rental_companies,id',
        'start_point' => 'required|string',
        'end_point' => 'required|string',
        'total_amount' => 'required|numeric',
        'trip_date' => 'required|date',
    ]);

    // إضافة created_by يدويًا
    $validated['created_by'] = auth()->id();

    // إنشاء الرحلة
    Trip::create($validated);

    return redirect()->route('trips.index')->with('success', 'تم إضافة الرحلة بنجاح');
}





    // صفحة تعديل الرحلة
    public function edit($id)
    {
        $companies = RentalCompany::all();
        $trip = Trip::findOrFail($id); // نجيب بيانات الرحلة نفسها
        $trucks = Truck::all();        // نجيب كل الشاحنات عشان القائمة
        $drivers = Driver::all();      // نجيب كل السواقين
    
        return view('trips.edit', compact('trip', 'trucks', 'drivers','companies'));
    }
    

    // تحديث الرحلة
    public function update(Request $request, $id)
    {
        $companies = RentalCompany::all();

        $trip = Trip::findOrFail($id);
    
        $trip->update($request->all());
    
        return redirect()->route('trips.index')->with('success', 'تم تحديث الرحلة بنجاح');
    }
public function close(Trip $trip)
{
    if ($trip->status === 'closed') {
        return redirect()->back()->with('info', 'الرحلة مغلقة مسبقاً.');
    }

    // حساب مجموع المصاريف
    $totalExpenses = $trip->expenses()->sum('amount');

    // حساب صافي الربح/الخسارة
    $netAmount = $trip->total_amount - $totalExpenses;

    // إضافة الحركة المالية تلقائياً
    AccountMovement::create([
        'date' => now(),
        'type' => $netAmount >= 0 ? 'income' : 'expense',
        'account' => 'Trip #' . $trip->id,
        'amount' => abs($netAmount),
        'description' => 'إغلاق الرحلة #' . $trip->id,
    ]);

    // تغيير حالة الرحلة وتسجيل تاريخ الإغلاق
    $trip->status = 'closed';
    $trip->closed_at = now();
    $trip->save();

    return redirect()->back()->with('success', 'تم إغلاق الرحلة وحساب الحركة المالية بنجاح.');
}



    // حذف الرحلة
    public function destroy(Trip $trip)
    {
        $trip->delete();
        return redirect()->route('trips.index')->with('success', 'تم حذف الرحلة بنجاح');
    }
}
