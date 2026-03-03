@extends('layouts.master')

@section('content')
<div class="container">
    <h2 class="mb-4">قائمة السائقين</h2>

    <a href="{{ route('drivers.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> إضافة سائق جديد
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped table-hover">
        <thead class="thead-dark">
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>رقم الهاتف</th>
                <th>رقم الرخصة</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($drivers as $driver)
                <tr>
                    <td>{{ $driver->id }}</td>
                    <td>{{ $driver->name }}</td>
                    <td>{{ $driver->phone }}</td>
                    <td>{{ $driver->license_number }}</td>
                    <td>
                        @if($driver->status === 'inactive')
                            <span class="badge badge-secondary">غير نشط</span>
                        @else
                            <span class="badge badge-success">نشط</span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
<button class="btn btn-sm btn-secondary dropdown-toggle" type="button"
    id="dropdownMenuButton{{ $driver->id }}" data-toggle="dropdown"
    aria-haspopup="true" aria-expanded="false">
    <i class="fas fa-cogs"></i> الإجراءات
</button>

<div class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $driver->id }}">
    <a class="dropdown-item" href="{{ route('drivers.edit', $driver->id) }}">
        <i class="fas fa-edit"></i> تعديل
    </a>

    <!-- رابط عهدة السائق الجديد -->
    <a class="dropdown-item" href="http://127.0.0.1:8000/driver-expenses/summary">
        <i class="fas fa-wallet"></i> عهدة السائق
    </a>

    <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST"
          onsubmit="return confirm('هل تريد حذف هذا السائق؟')">
        @csrf
        @method('DELETE')
        <button class="dropdown-item text-danger" type="submit">
            <i class="fas fa-trash-alt"></i> حذف
        </button>
    </form>
</div>

                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
