@extends('layouts.master')

@section('title', '➕ إضافة شركة متعاقدة')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">➕ إضافة شركة متعاقدة</h2>

        <form action="{{ route('rental-companies.store') }}" method="POST">

        @csrf
        <div class="mb-3">
            <label class="form-label">اسم الشركة</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">رقم العقد</label>
            <input type="text" name="contract_number" class="form-control">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">تاريخ بداية العقد</label>
                <input type="date" name="contract_start" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">تاريخ نهاية العقد</label>
                <input type="date" name="contract_end" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">ملاحظات</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">حفظ</button>
    </form>
</div>
@endsection
