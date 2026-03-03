@extends('layouts.master')

@section('title', 'إضافة مصروف شهري للسائق')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">إضافة مصروف شهري للسائق</h2>

    {{-- رسائل النجاح --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- رسائل الأخطاء --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('driver-expenses.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>السائق</label>
            <select name="driver_id" class="form-control" required>
                <option value="">-- اختر السائق --</option>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}" {{ old('driver_id')==$driver->id?'selected':'' }}>
                        {{ $driver->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mt-2">
            <label>السنة</label>
            <input type="number" name="year" value="{{ old('year', date('Y')) }}" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>الشهر</label>
            <input type="number" name="month" value="{{ old('month', date('m')) }}" min="1" max="12" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label>قيمة المكافأة لكل رد</label>
            <input type="number" step="0.01" name="bonus_per_trip" value="{{ old('bonus_per_trip', 200) }}" class="form-control" required>
        </div>

 

        <div class="form-group mt-2">
            <label>المبلغ الشهري (العهدة)</label>
            <input type="number" step="0.01" name="allowance" value="{{ old('allowance', 0) }}" class="form-control" required>
        </div>

        {{-- اختياري: إن بقي عندك عمود fixed_expense في الجدول --}}
        <input type="hidden" name="fixed_expense" value="{{ old('fixed_expense', 0) }}">

        <button type="submit" class="btn btn-success mt-3">حفظ</button>
    </form>
</div>
@endsection
