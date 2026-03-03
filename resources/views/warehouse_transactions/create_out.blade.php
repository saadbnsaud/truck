@extends('layouts.master')

@section('title', 'إضافة حركة صرف من المخزون')

@section('content')
<div class="container">
    <h2 class="my-3">➖ صرف كمية من المخزون</h2>

    <form action="{{ route('warehouse-transactions.store') }}" method="POST">
    @csrf
    <input type="hidden" name="transaction_type" value="out">
    <input type="hidden" name="source" value="warehouse"> <!-- هذا يحل مشكلة Validation -->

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
        <label class="form-label">الشاحنة (اختياري)</label>
        <select name="truck_id" class="form-control">
            <option value="">-- بدون شاحنة --</option>
            @foreach($trucks as $truck)
                <option value="{{ $truck->id }}">{{ $truck->plate_number }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">الكمية</label>
        <input type="number" step="0.01" name="quantity" class="form-control" value="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">التاريخ</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-danger">💾 صرف من المخزون</button>
    <a href="{{ route('warehouse-transactions.index') }}" class="btn btn-secondary">رجوع</a>
</form>

@endsection
