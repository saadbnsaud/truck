<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountMovement;

class AccountMovementController extends Controller
{
    // عرض الحركات المالية
    public function index()
    {
        $movements = AccountMovement::orderBy('date', 'desc')->get();

        $totalAmount = AccountMovement::sum('amount');
        $currentBalance = $totalAmount; // ما فيه نوع، يعني المجموع الكلي فقط

        return view('account_movements.index', compact(
            'movements', 'currentBalance'
        ));
    }

    // عرض فورم إنشاء حركة
    public function create()
    {
        return view('account_movements.create');
    }

    // حفظ الحركة المالية
public function store(Request $request)
{
    $request->validate([
        'date' => 'required|date',
        'account' => 'required|string|max:50',
        'amount' => 'required|numeric',
    ]);

    // تحقق إذا كان هناك سجل موجود بنفس الحساب
    $exists = AccountMovement::where('account', $request->account)->first();

    if ($exists) {
        return redirect()->back()->with('error', 'لا يمكن إضافة أكثر من سجل لهذا الحساب!');
    }

    AccountMovement::create([
        'date' => $request->date,
        'account' => $request->account,
         'type' => 'opening',
        'amount' => $request->amount,
        'description' => $request->description ?? ''
    ]);

    return redirect()->route('account_movements.index')->with('success', 'تمت إضافة الحركة المالية بنجاح!');
}


    // عرض فورم التعديل
    public function edit($id)
    {
        $movement = AccountMovement::findOrFail($id);
        return view('account_movements.edit', compact('movement'));
    }

    // تحديث بيانات الحركة
    public function update(Request $request, $id)
    {
        $movement = AccountMovement::findOrFail($id);

        $request->validate([
            'date' => 'required|date',
            'account' => 'required|string|max:50',
            'amount' => 'required|numeric',
        ]);

        $movement->update([
            'date' => $request->date,
            'account' => $request->account,
            'amount' => $request->amount,
            'description' => $request->description ?? ''
        ]);

        return redirect()->route('account_movements.index')->with('success', 'تم تحديث الحركة المالية بنجاح!');
    }

    // حذف الحركة
    public function destroy($id)
    {
        $movement = AccountMovement::findOrFail($id);
        $movement->delete();

        return redirect()->route('account_movements.index')->with('success', 'تم حذف الحركة المالية بنجاح!');
    }
}
