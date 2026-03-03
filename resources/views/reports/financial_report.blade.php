@extends('layouts.master')

@section('title', 'السجل المالي')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">السجل المالي للشركة</h2>

    <div class="alert alert-info">
        <strong>الرصيد الافتتاحي:</strong> {{ number_format($openingAmount, 2) }} ريال
    </div>

    <div class="card shadow-sm border-primary mb-4">
        <div class="card-header bg-primary text-white d-flex align-items-center">
            <i class="fas fa-wallet mr-2"></i> رواتب الموظفين (مدفوعة)
        </div>
        <div class="card-body">
            <p>عدد الرواتب: {{ $salaries->count() }}, الإجمالي: {{ number_format($totalSalaries, 2) }} ريال</p>
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الموظف</th>
                            <th>المبلغ</th>
                            <th>تاريخ الصرف</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($salaries as $salary)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $salary->user->name }}</td>
                            <td>{{ number_format($salary->amount, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($salary->paid_at)->format('Y-m-d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-success mb-4">
        <div class="card-header bg-success text-white d-flex align-items-center">
            <i class="fas fa-truck mr-2"></i> دخل الرحلات
        </div>
        <div class="card-body">
            <p class="mb-3">
                <strong>عدد الرحلات:</strong> {{ $trips->count() }} <br>
                <strong>الإجمالي:</strong> {{ number_format($totalTripsIncome, 2) }} ريال
            </p>
 
        </div>
    </div>

    <div class="card shadow-sm border-warning mb-4">
        <div class="card-header bg-warning text-dark d-flex align-items-center">
            <i class="fas fa-file-invoice-dollar mr-2"></i> عهد السائقين
        </div>
        <div class="card-body">
            <p>عدد السجلات: {{ $driverAdvances->records_count ?? 0 }}, الإجمالي: {{ number_format($totalDriverAdvances, 2) }} ريال</p>
        </div>
    </div>

    <hr>

    <h3>الرصيد النهائي للشركة: 
        <span class="{{ $finalBalance < 0 ? 'text-danger' : 'text-success' }}">
            {{ number_format($finalBalance, 2) }} ريال
        </span>
    </h3>
</div>
@endsection
