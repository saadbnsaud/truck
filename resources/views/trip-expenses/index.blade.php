@extends('layouts.master')

@section('content')
<div class="container">
<h1>قائمة المصاريف - الرحلة رقم {{ $trip->id }}</h1>

@if($trip->status === 'open' || auth()->user()->isAdmin())
    <a href="{{ route('trip-expenses.create', $trip->id) }}" class="btn btn-success">➕ إضافة مصروف</a>
@endif


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>وصف المصروف</th>
                <th>المبلغ</th>
                <th>تاريخ المصروف</th>
                <th>رقم الرحلة</th>
                <th>الشاحنة</th>
                <th>السائق</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tripExpenses as $expense)
            <tr>
                <td>{{ $expense->description }}</td>
                <td>{{ $expense->amount }}</td>
                <td>{{ $expense->expense_date }}</td>
                <td>{{ $expense->trip->id }}</td>
                <td>{{ $expense->trip->truck->plate_number ?? '-' }}</td>
                <td>{{ $expense->trip->driver->name ?? '-' }}</td>
                
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $tripExpenses->links() }}  {{-- لو تستخدم Pagination --}}
</div>
@endsection
