@extends('layouts.master')

@section('title', 'إضافة حركة مالية')

@section('content')
<div class="container">
    <h2 class="my-3">➕ إضافة حركة مالية جديدة</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif


    <form action="{{ route('account_movements.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="date" class="form-label">التاريخ</label>
            <input type="date" name="date" class="form-control" required>
        </div>

 

        <div class="mb-3">
            <label for="account" class="form-label">الحساب</label>
            <input type="text" name="account" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">المبلغ</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">ملاحظات</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">💾 حفظ</button>
        <a href="{{ route('account_movements.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
