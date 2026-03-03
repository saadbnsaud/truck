@extends('layouts.master')

@section('title', 'الحركات المالية')

@section('content')
<div class="container">
    <h2 class="my-3">📋 الحركات المالية</h2>

    {{-- زر إضافة حركة جديدة --}}
    <a href="{{ route('account_movements.create') }}" class="btn btn-success mb-3">
        + إضافة حركة جديدة
    </a>

    {{-- عرض الرسائل --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- جدول عرض الحركات --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>النوع</th>
                <th>الحساب</th>
                <th>المبلغ</th>
                <th>الوصف</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $movement)
            <tr>
                <td>{{ $movement->date->format('Y-m-d') }}</td>
                <td>{{ ucfirst($movement->type) }}</td>
                <td>{{ $movement->account }}</td>
                <td>{{ number_format($movement->amount, 2) }}</td>
                <td>{{ $movement->description }}</td>
                <td>
                    <a href="{{ route('account_movements.edit', $movement->id) }}" class="btn btn-primary btn-sm">تعديل</a>
                    <form action="{{ route('account_movements.destroy', $movement->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">لا توجد حركات مالية حتى الآن.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

 
</div>
@endsection
