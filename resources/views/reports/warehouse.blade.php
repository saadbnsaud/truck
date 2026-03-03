@extends('layouts.master')

@section('title', 'تقارير المخزن')

@section('content')
<div class="container">
    <h2 class="my-3">تقارير المخزن</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>الصنف</th>
                <th>الشاحنة</th>
                <th>الكمية</th>
                <th>النوع</th>
                <th>المصدر</th>
                <th>رقم الفاتورة</th>
                <th>التاريخ</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $transaction->item->name ?? '-' }}</td>
                <td>{{ $transaction->truck->plate_number ?? '-' }}</td>
                <td>{{ $transaction->quantity }} {{ $transaction->item->unit ?? '' }}</td>
                <td>{{ ucfirst($transaction->transaction_type) }}</td>
                <td>{{ $transaction->source == 'warehouse' ? 'من المستودع' : 'مصدر خارجي' }}</td>
                <td>{{ $transaction->invoice_number ?? '-' }}</td>
                <td>{{ $transaction->date }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">لا توجد حركات</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
