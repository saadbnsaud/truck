@extends('layouts.master')

@section('title', 'تقرير الشاحنات الشهرية')

@section('content')
<div class="container-fluid p-0">

@php
    $allTripsNetTotal = 0; // متغير لتجميع صافي كل الرحلات
@endphp

<div class="container-fluid p-0">

    @foreach($trucks as $truck)
        <table class="table table-bordered table-striped mb-2">
            <thead class="table-primary">
                <tr data-toggle="collapse" data-target="#truck-{{ $truck->id }}" style="cursor: pointer;">
                    <th colspan="6">
                        {{ $truck->plate_number }} — عدد الرحلات: {{ $truck->trips->count() }}
                    </th>
                </tr>
                <tr class="collapse" id="truck-{{ $truck->id }}">
                    <th>تاريخ الرحلة</th>
                    <th>إجمالي الإيرادات</th>
                    <th>إجمالي المصاريف</th>
                    <th>صافي الربح</th>
                    <th>الحالة</th>
                    <th>تاريخ الإغلاق</th>
                </tr>
            </thead>
            <tbody class="collapse" id="truck-{{ $truck->id }}">
                @foreach($truck->trips as $trip)
                    @php
                        $totalExpenses = $trip->expenses->sum('amount');
                        $netAmount = $trip->total_amount - $totalExpenses;
                        $allTripsNetTotal += $netAmount; // نجمع صافي كل رحلة
                    @endphp
                    <tr>
                        <td>{{ $trip->trip_date }}</td>
                        <td>{{ number_format($trip->total_amount,2) }} ريال</td>
                        <td>{{ number_format($totalExpenses,2) }} ريال</td>
                        <td>{{ number_format($netAmount,2) }} ريال</td>
                        <td>
                            @if($trip->status === 'closed')
                                <span class="badge badge-secondary">مغلقة</span>
                            @else
                                <span class="badge badge-success">مفتوحة</span>
                            @endif
                        </td>
                        <td>{{ $trip->closed_at ? \Carbon\Carbon::parse($trip->closed_at)->format('d-m-Y') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    {{-- ليبل لإظهار مجموع صافي كل الرحلات --}}
    <div class="mt-3">
        <label class="font-weight-bold">📊 مجموع صافي جميع الرحلات:</label>
        <span class="badge badge-info text-dark" style="font-size: 1rem;">
            {{ number_format($allTripsNetTotal, 2) }} ريال
        </span>
    </div>

</div>

</div>
@endsection
