@extends('layouts.master')

@section('content')
<div class="container">
    <h2>إضافة رحلة جديدة</h2>

    <form action="{{ route('trips.store') }}" method="POST">
        @csrf
        <!-- بيانات الرحلة -->
        <div class="form-group">
            <label>الشاحنة</label>
            <select name="truck_id" class="form-control" required>
                @foreach($trucks as $truck)
                    <option value="{{ $truck->id }}">{{ $truck->plate_number }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>السائق</label>
            <select name="driver_id" class="form-control" required>
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>نقطة البداية</label>
            <input type="text" name="start_point" class="form-control" required>
        </div>

        <div class="form-group">
            <label>نقطة النهاية</label>
            <input type="text" name="end_point" class="form-control" required>
        </div>

        <div class="form-group">
            <label>الإجمالي</label>
            <input type="number" name="total_amount" class="form-control" step="0.01" required>
        </div>

 

        <div class="form-group">
            <label>تاريخ الرحلة</label>
            <input type="date" name="trip_date" class="form-control" required>
        </div>
 <div class="mb-3">
    <label class="form-label">الشركة المتعاقدة (اختياري)</label>
    <select name="company_id" class="form-control">
        <option value="">-- بدون شركة --</option>
        @foreach($companies as $company)
            <option value="{{ $company->id }}">{{ $company->name }}</option>
        @endforeach
    </select>
</div>


        <button type="submit" class="btn btn-success mt-2">إضافة</button>
    </form>
</div>
@endsection
