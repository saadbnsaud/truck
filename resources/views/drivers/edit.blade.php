@extends('layouts.master')

@section('content')
<div class="container">
    <h2>تعديل بيانات السائق</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('drivers.update', $driver->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>الاسم</label>
            <input type="text" name="name" class="form-control" value="{{ $driver->name }}" required>
        </div>

        <div class="form-group">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" class="form-control" value="{{ $driver->phone }}">
        </div>

        <div class="form-group">
            <label>رقم الرخصة</label>
            <input type="text" name="license_number" class="form-control" value="{{ $driver->license_number }}">
        </div>

        <div class="form-group">
            <label>الحالة</label>
            <select name="status" class="form-control">
                <option value="active" {{ $driver->status == 'active' ? 'selected' : '' }}>نشط</option>
                <option value="inactive" {{ $driver->status == 'inactive' ? 'selected' : '' }}>غير نشط</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success mt-2">تحديث</button>
    </form>
</div>
@endsection
