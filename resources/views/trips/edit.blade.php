@extends('layouts.master')

@section('title', 'تعديل الرحلة')

@section('content')
<div class="container">
    <h2 class="my-3">تعديل الرحلة</h2>

    <form action="{{ route('trips.update', $trip->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="truck_id" class="form-label">الشاحنة</label>
            <select name="truck_id" id="truck_id" class="form-control">
                @foreach($trucks as $truck)
                    <option value="{{ $truck->id }}" 
                        {{ old('truck_id', $trip->truck_id) == $truck->id ? 'selected' : '' }}>
                        {{ $truck->plate_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="driver_id" class="form-label">السائق</label>
            <select name="driver_id" id="driver_id" class="form-control">
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}" 
                        {{ old('driver_id', $trip->driver_id) == $driver->id ? 'selected' : '' }}>
                        {{ $driver->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="start_point" class="form-label">من</label>
            <input type="text" name="start_point" class="form-control" 
                   value="{{ old('start_point', $trip->start_point) }}">
        </div>

        <div class="mb-3">
            <label for="end_point" class="form-label">إلى</label>
            <input type="text" name="end_point" class="form-control" 
                   value="{{ old('end_point', $trip->end_point) }}">
        </div>

        <div class="mb-3">
            <label for="total_amount" class="form-label">الدخل</label>
            <input type="number" step="0.01" name="total_amount" class="form-control" 
                   value="{{ old('total_amount', $trip->total_amount) }}">
        </div>

 

        <div class="mb-3">
            <label for="trip_date" class="form-label">تاريخ الرحلة</label>
            <input type="date" name="trip_date" class="form-control" 
                   value="{{ old('trip_date', $trip->trip_date) }}">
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

        <button type="submit" class="btn btn-primary">تحديث الرحلة</button>
    </form>
</div>
@endsection
