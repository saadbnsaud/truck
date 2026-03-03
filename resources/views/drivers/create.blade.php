@extends('layouts.master')

@section('content')
<div class="container">
    <h2>إضافة سائق جديد</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('drivers.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>الاسم</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>رقم الهاتف</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="form-group">
            <label>رقم الرخصة</label>
            <input type="text" name="license_number" class="form-control">
        </div>

        <div class="form-group">
            <label>الحالة</label>
            <select name="status" class="form-control">
                <option value="active">نشط</option>
                <option value="inactive">غير نشط</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success mt-2">حفظ</button>
    </form>
</div>
@endsection
