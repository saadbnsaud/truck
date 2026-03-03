<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    // عرض كل السائقين
    public function index()
    {
        $drivers = Driver::all();
        return view('drivers.index', compact('drivers'));
    }

    // عرض نموذج إضافة سائق
    public function create()
    {
        return view('drivers.create');
    }

    // تخزين سائق جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'license_number' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        Driver::create($request->all());

        return redirect()->route('drivers.index')->with('success', 'تم إضافة السائق بنجاح');
    }

    // عرض نموذج تعديل السائق
    public function edit(Driver $driver)
    {
        return view('drivers.edit', compact('driver'));
    }

    // تحديث بيانات السائق
    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'license_number' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ]);

        $driver->update($request->all());

        return redirect()->route('drivers.index')->with('success', 'تم تعديل بيانات السائق بنجاح');
    }

    // حذف السائق
    public function destroy(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'تم حذف السائق بنجاح');
    }
}
