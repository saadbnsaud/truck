@extends('layouts.master')

@section('title', 'تعديل الصنف')

@section('content')
<div class="container">
    <h2 class="my-3">✏ تعديل الصنف</h2>

    <form action="{{ route('warehouse-items.update', $item->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">اسم الصنف</label>
            <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
        </div>

        <div class="mb-3">
            <label for="unit" class="form-label">الوحدة</label>
            <input type="text" name="unit" class="form-control" value="{{ $item->unit }}" required>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">الكمية</label>
            <input type="number" step="0.01" name="quantity" class="form-control" value="{{ $item->quantity }}">
        </div>

        <button type="submit" class="btn btn-primary">🔄 تحديث</button>
        <a href="{{ route('warehouse-items.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
