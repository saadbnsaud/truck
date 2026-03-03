 @extends('layouts.master')

@section('content')
<div class="container">
    <h2>إضافة شاحنة جديدة</h2>
    <form action="{{ route('trucks.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>رقم اللوحة</label>
            <input type="text" name="plate_number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>الرقم الداخلي</label>
            <input type="text" name="truck_number" class="form-control">
        </div>
        <div class="mb-3">
            <label>الموديل</label>
            <input type="text" name="model" class="form-control">
        </div>
        <div class="mb-3">
            <label>السنة</label>
            <input type="number" name="year" class="form-control">
        </div>
        <div class="mb-3">
    <label class="form-label">السائق (اختياري)</label>
    <select name="driver_id" class="form-control">
        <option value="">-- بدون سائق --</option>
        @foreach($drivers as $driver)
            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
        @endforeach
    </select>
</div>

        <button type="submit" class="btn btn-primary">حفظ</button>
    </form>
</div>
@endsection
