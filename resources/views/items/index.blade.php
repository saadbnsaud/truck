@extends('layouts.master')

@section('title', 'الأصناف')

@section('content')
<div class="container">
    <h2 class="my-3">إدارة الأصناف</h2>

    <a href="{{ route('warehouse-items.create') }}" class="btn btn-success mb-3">➕ إضافة صنف جديد</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>الاسم</th>
                <th>الوحدة</th>
                <th>الكمية</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->unit }}</td>
                <td>{{ $item->quantity }}</td>
                <td>
                    <a href="{{ route('warehouse-items.edit', $item->id) }}" class="btn btn-primary btn-sm">✏ تعديل</a>
                    <a href="{{ route('warehouse-items.delete', $item->id) }}" 
                       onclick="return confirm('هل أنت متأكد من الحذف؟')" 
                       class="btn btn-danger btn-sm">🗑 حذف</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">لا توجد أصناف حاليا</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
