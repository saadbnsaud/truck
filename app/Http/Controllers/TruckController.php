<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Truck;
use Illuminate\Http\Request;

class TruckController extends Controller
{
    public function index()
    {
        $trucks = Truck::all();
        return view('trucks.index', compact('trucks'));
    }

    public function create()
    {
        $drivers = Driver::orderBy('name')->get(); // جلب كل السائقين
        return view('trucks.create', compact('drivers'));
    }
    

    public function store(Request $request)
    {
        // تحقق من صحة البيانات
        $request->validate([
            'plate_number' => 'required|unique:trucks',
            'truck_number' => 'nullable',
            'model'        => 'nullable',
            'year'         => 'nullable|digits:4',
            'driver_id'    => 'nullable|exists:drivers,id', // السماح بخيار السائق
        ]);
    
        // إنشاء الشاحنة مع اختيار السائق
        Truck::create($request->only([
            'plate_number', 
            'truck_number', 
            'model', 
            'year', 
            'status', 
            'driver_id' // إضافة الحقل هنا
        ]));
    
        return redirect()->route('trucks.index')
                         ->with('success', 'تم إضافة الشاحنة بنجاح');
    }
    

    public function edit(Truck $truck)
    {
        $drivers = Driver::orderBy('name')->get();
        return view('trucks.edit', compact('truck', 'drivers'));
    }
    

    public function update(Request $request, Truck $truck)
    {
        $request->validate([
            'plate_number' => 'required|unique:trucks,plate_number,' . $truck->id,
            'truck_number' => 'nullable',
            'model'        => 'nullable',
            'year'         => 'nullable|digits:4',
            'status'       => 'required|in:active,inactive',
            'driver_id'    => 'nullable|exists:drivers,id',
        ]);
    
        $truck->update($request->only(['plate_number', 'truck_number', 'model', 'year', 'status', 'driver_id']));
    
        return redirect()->route('trucks.index')->with('success', 'تم تحديث بيانات الشاحنة بنجاح');
    }
    


    public function destroy(Truck $truck)
    {
        $truck->delete();
        return redirect()->route('trucks.index')->with('success', 'تم حذف الشاحنة');
    }
}


