<?php

namespace App\Http\Controllers;

use App\Models\WarehouseItem;
use App\Models\WarehouseTransaction;
use App\Models\Truck;
// (اختياري حالياً) use App\Models\WarehouseTransaction;
use Illuminate\Http\Request;

class WarehouseTransactionController extends Controller
{
    // قائمة الحركات (نقدر نكملها لاحقاً)
public function index()
{
    $transactions = WarehouseTransaction::with(['item', 'truck'])
        ->orderBy('date', 'desc')
        ->get(); // <-- بدل paginate(10) بـ get()

    return view('warehouse_transactions.index', compact('transactions'));
}


    // نموذج إضافة حركة
    public function create()
    {
        $items  = WarehouseItem::orderBy('name')->get();
        $trucks = Truck::orderBy('plate_number')->get();

        return view('warehouse_transactions.create', compact('items', 'trucks'));
    }
// صفحة إضافة حركة IN
public function createIn()
{
    $items  = WarehouseItem::orderBy('name')->get();
    // لا نحتاج الشاحنات هنا
    return view('warehouse_transactions.create_in', compact('items'));
}

// صفحة إضافة حركة OUT
public function createOut()
{
    $items  = WarehouseItem::orderBy('name')->get();
    $trucks = Truck::orderBy('plate_number')->get();
    return view('warehouse_transactions.create_out', compact('items', 'trucks'));
}

    // نخليه لاحقاً لما تبي تحفظ البيانات
    public function store(Request $request)
    {
        // تحقق من صحة البيانات
        $request->validate([
            'item_id' => 'required|exists:warehouse_items,id',
            'truck_id' => 'nullable|exists:trucks,id',
            'transaction_type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|numeric|min:0.01',
            'source' => 'required|in:warehouse,external',
            'invoice_number' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);
    
        // إنشاء حركة جديدة
        $transaction = WarehouseTransaction::create($request->all());
    
        // تحديث كمية الصنف في المخزون
        $item = WarehouseItem::find($request->item_id);
        if ($request->transaction_type === 'in') {
            $item->quantity += $request->quantity;
        } elseif ($request->transaction_type === 'out') {
            $item->quantity -= $request->quantity;
        } elseif ($request->transaction_type === 'adjustment') {
            // التعديل اليدوي نعتبر الكمية كما هي (يمكن تعديلها حسب حاجتك)
            $item->quantity = $item->quantity; 
        }
        $item->save();
    
        // إعادة التوجيه مع رسالة نجاح
        return redirect()->route('warehouse-transactions.index')
                         ->with('success', 'تم حفظ الحركة بنجاح!');
    }

    // نموذج تعديل حركة
public function edit($id)
{
    $transaction = WarehouseTransaction::findOrFail($id);
    $items  = WarehouseItem::orderBy('name')->get();
    $trucks = Truck::orderBy('plate_number')->get();

    return view('warehouse_transactions.edit', compact('transaction', 'items', 'trucks'));
}

// تحديث الحركة
public function update(Request $request, $id)
{
    $transaction = WarehouseTransaction::findOrFail($id);

    $request->validate([
        'item_id' => 'required|exists:warehouse_items,id',
        'truck_id' => 'nullable|exists:trucks,id',
        'transaction_type' => 'required|in:in,out,adjustment',
        'quantity' => 'required|numeric|min:0.01',
        'source' => 'required|in:warehouse,external',
        'invoice_number' => 'nullable|string|max:255',
        'date' => 'required|date',
    ]);

    // خصم أو إضافة من المخزون حسب النوع القديم والجديد
    $oldQuantity = $transaction->quantity;
    $oldType     = $transaction->transaction_type;

    $item = WarehouseItem::find($request->item_id);

    // التراجع عن الكمية القديمة
    if ($oldType === 'in') {
        $item->quantity -= $oldQuantity;
    } elseif ($oldType === 'out') {
        $item->quantity += $oldQuantity;
    }

    // تطبيق الكمية الجديدة
    if ($request->transaction_type === 'in') {
        $item->quantity += $request->quantity;
    } elseif ($request->transaction_type === 'out') {
        $item->quantity -= $request->quantity;
    }
    $item->save();

    // تحديث السجل
    $transaction->update($request->all());

    return redirect()->route('warehouse-transactions.index')
                     ->with('success', 'تم تحديث الحركة بنجاح!');
}

}    
