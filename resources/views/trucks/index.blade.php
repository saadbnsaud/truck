@extends('layouts.master')
@section('content')
<div class="container">
    <h2>قائمة الشاحنات</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('trucks.create') }}" class="btn btn-primary mb-3">إضافة شاحنة</a>

    <table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>رقم اللوحة</th>
            <th>الرقم الداخلي</th>
            <th>الموديل</th>
            <th>السنة</th>
            <th>الحالة</th>
            <th>السائق</th> <!-- هذا العمود الجديد -->
            <th>العمليات</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($trucks as $truck)
            <tr>
                <td>{{ $truck->id }}</td>
                <td>{{ $truck->plate_number }}</td>
                <td>{{ $truck->truck_number }}</td>
                <td>{{ $truck->model }}</td>
                <td>{{ $truck->year }}</td>
                <td>{{ $truck->status == 'active' ? 'نشطة' : 'موقوفة' }}</td>
                <td>{{ $truck->driver?->name ?? '-' }}</td> <!-- اسم السائق -->
                <td>
                    <a href="{{ route('trucks.edit', $truck->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <form action="{{ route('trucks.destroy', $truck->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">لا توجد شاحنات مسجلة</td>
            </tr>
        @endforelse
    </tbody>
</table>

</div>
@endsection
