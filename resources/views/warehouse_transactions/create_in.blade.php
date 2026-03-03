@extends('layouts.master')

@section('title', 'إضافة حركة إضافة للمخزون')

@section('content')
<div class="container">
    <h2 class="my-3">➕ إضافة كمية للمخزون</h2>

    <form action="{{ route('warehouse-transactions.store') }}" method="POST">
        @csrf

        <!-- نوع الحركة ثابت IN -->
        <input type="hidden" name="transaction_type" value="in">

        <!-- المصدر ثابت خارجي -->
        <input type="hidden" name="source" value="external">

        <div class="mb-3">
            <label class="form-label">الصنف</label>
            <select name="item_id" class="form-control" required>
                <option value="">-- اختر الصنف --</option>
                @foreach($items as $item)
                    <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->quantity }} {{ $item->unit }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الكمية</label>
            <input type="number" step="0.01" name="quantity" class="form-control" value="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">رقم الفاتورة (اختياري)</label>
            <input type="text" name="invoice_number" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">التاريخ</label>
            <input type="date" name="date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">💾 إضافة للمخزون</button>
        <a href="{{ route('warehouse-transactions.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
