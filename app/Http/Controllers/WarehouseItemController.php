<?php

namespace App\Http\Controllers;

use App\Models\WarehouseItem;
use Illuminate\Http\Request;

class WarehouseItemController extends Controller
{
    public function index()
    {
        $items = WarehouseItem::all();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        WarehouseItem::create($request->all());
        return redirect()->route('warehouse-items.index');
    }

    public function edit($id)
    {
        $item = WarehouseItem::findOrFail($id);
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = WarehouseItem::findOrFail($id);
        $item->update($request->all());
        return redirect()->route('warehouse-items.index');
    }

    public function destroy($id)
    {
        $item = WarehouseItem::findOrFail($id);
        $item->delete();
        return redirect()->route('warehouse-items.index');
    }
}
