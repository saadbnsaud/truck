<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TripExpense;
use App\Models\Trip;
use App\Models\ExpenseType;
class TripExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
public function index($tripId)
{
    $trip = Trip::findOrFail($tripId);
    $tripExpenses = $trip->expenses()->with(['trip.driver', 'trip.truck'])->latest()->paginate(10);

    return view('trip-expenses.index', compact('trip', 'tripExpenses'));
}






    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
public function create($tripId)
{
    $trip = Trip::findOrFail($tripId);
    $expenseTypes = ExpenseType::all(); // << هنا كانت المشكلة
    return view('trip-expenses.create', compact('trip', 'expenseTypes'));
}



public function store(Request $request, $tripId)
{
 
$trip = Trip::findOrFail($tripId);

if ($trip->status === 'closed' && !auth()->user()->isAdmin()) {
    return redirect()->back()
        ->with('error', 'لا يمكن إضافة مصروف لرحلة مغلقة إلا من قبل المدير');
}

    // ✅ التحقق من صحة البيانات
    $request->validate([
        'description' => 'required|string|max:255',
        'amount' => 'required|numeric|min:0',
        'expense_date' => 'required|date',
        'expense_type_id' => 'nullable|exists:expense_types,id',
    ]);

    // ✅ إنشاء المصروف
    TripExpense::create([
        'trip_id' => $tripId,
        'description' => $request->description,
        'amount' => $request->amount,
        'expense_date' => $request->expense_date,
        'expense_type_id' => $request->expense_type_id,
    ]);

    return redirect()->route('trip-expenses.index', $tripId)
        ->with('success', 'تم إضافة المصروف بنجاح');
}



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
 

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
