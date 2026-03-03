<?php


namespace App\Http\Controllers;

use App\Models\RentalCompany;
use Illuminate\Http\Request;

class RentalCompanyController extends Controller
{
    public function index()
    {
        $companies = RentalCompany::latest()->get();
        return view('rental_companies.index', compact('companies'));
    }

    public function create()
    {
        return view('rental_companies.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'contact_person' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email',
        'address' => 'nullable|string',
        'contract_number' => 'nullable|string|max:255',
    ]);

    RentalCompany::create($request->only([
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'contract_number',
    ]));

    return redirect()->route('rental-companies.index')->with('success', 'تمت إضافة الشركة بنجاح');
}
public function edit($id)
{
    $company = RentalCompany::findOrFail($id);
    return view('rental_companies.edit', compact('company'));
}

public function destroy($id)
{
    $company = RentalCompany::findOrFail($id);
    $company->delete();

    return redirect()->route('rental-companies.index')->with('success', 'تم حذف الشركة بنجاح');
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'contract_number' => 'nullable|string|max:255',
        'contact_person' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email',
        'address' => 'nullable|string',
    ]);

    $company = RentalCompany::findOrFail($id);

    $company->update($request->only([
        'name',
        'contract_number',
        'contact_person',
        'phone',
        'email',
        'address',
    ]));

    return redirect()->route('rental-companies.index')->with('success', 'تم تحديث بيانات الشركة بنجاح');
}
public function tripsCount()
{
    $companies = RentalCompany::withCount('trips')->get(); // ← هذه تحسب عدد الرحلات

    return view('reports.trips_count', compact('companies'));
}
public function show($id)
{
    // ممكن ترجع عرض تفاصيل الشركة هنا
    return redirect()->route('rental-companies.index');
}


}

 
