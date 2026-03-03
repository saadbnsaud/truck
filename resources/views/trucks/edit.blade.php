@extends('layouts.master')
@section('content')
<div class="container">
    <h2>تعديل الشاحنة</h2>

    <form action="{{ route('trucks.update', $truck->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>رقم اللوحة</label>
            <input type="text" name="plate_number" class="form-control" value="{{ $truck->plate_number }}" required>
        </div>
        <div class="mb-3">
            <label>الرقم الداخلي</label>
            <input type="text" name="truck_number" class="form-control" value="{{ $truck->truck_number }}">
        </div>
        <div class="mb-3">
            <label>الموديل</label>
            <input type="text" name="model" class="form-control" value="{{ $truck->model }}">
        </div>
        <div class="mb-3">
            <label>السنة</label>
            <input type="number" name="year" class="form-control" value="{{ $truck->year }}">
        </div>
        <div class="mb-3">
    <label>السائق</label>
    <select name="driver_id" class="form-control">
        <option value="">-- بدون سائق --</option>
        @foreach($drivers as $driver)
            <option value="{{ $driver->id }}" {{ $truck->driver_id == $driver->id ? 'selected' : '' }}>
                {{ $driver->name }}
            </option>
        @endforeach
    </select>
</div>

        <div class="mb-3">
            <label>الحالة</label>
            <select name="status" class="form-control">
                <option value="active" {{ $truck->status == 'active' ? 'selected' : '' }}>نشطة</option>
                <option value="inactive" {{ $truck->status == 'inactive' ? 'selected' : '' }}>موقوفة</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('trucks.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
