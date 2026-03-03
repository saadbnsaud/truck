@extends('layouts.master')

@section('title', 'تعديل حركة المخزون')

@section('content')
<div class="container">
    <h2 class="my-3">✏️ تعديل حركة المخزون</h2>

    <form action="{{ route('warehouse-transactions.update', $transaction->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">الصنف</label>
            <select name="item_id" class="form-control" required>
                @foreach($items as $item)
                    <option value="{{ $item->id }}"
                        {{ $transaction->item_id == $item->id ? 'selected' : '' }}>
                        {{ $item->name }} ({{ $item->quantity }} {{ $item->unit }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">نوع الحركة</label>
            <select name="transaction_type" class="form-control" required>
                <option value="in" {{ $transaction->transaction_type == 'in' ? 'selected' : '' }}>إضافة</option>
                <option value="out" {{ $transaction->transaction_type == 'out' ? 'selected' : '' }}>صرف</option>
                <option value="adjustment" {{ $transaction->transaction_type == 'adjustment' ? 'selected' : '' }}>تسوية يدوية</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">الكمية</label>
            <input type="number" step="0.01" name="quantity" class="form-control"
                   value="{{ old('quantity', $transaction->quantity) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">الشاحنة (اختياري)</label>
            <select name="truck_id" class="form-control">
                <option value="">-- بدون شاحنة --</option>
                @foreach($trucks as $truck)
                    <option value="{{ $truck->id }}"
                        {{ $transaction->truck_id == $truck->id ? 'selected' : '' }}>
                        {{ $truck->plate_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">المصدر</label>
            <select name="source" class="form-control" required>
                <option value="warehouse" {{ $transaction->source == 'warehouse' ? 'selected' : '' }}>من المستودع</option>
                <option value="external" {{ $transaction->source == 'external' ? 'selected' : '' }}>شراء خارجي</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">رقم الفاتورة (اختياري)</label>
            <input type="text" name="invoice_number" class="form-control"
                   value="{{ old('invoice_number', $transaction->invoice_number) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">التاريخ</label>
            <input type="date" name="date" class="form-control"
            value="{{ old('date', $transaction->date) }}"required>
        </div>

        <button type="submit" class="btn btn-primary">💾 تحديث الحركة</button>
        <a href="{{ route('warehouse-transactions.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
