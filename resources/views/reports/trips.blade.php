@extends('layouts.master')

@section('title', 'تقارير الرحلات')

@section('css')
<!-- هنا ممكن تحط أي CSS إضافي خاص بالتقارير -->
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="left-content">
        <h2 class="main-content-title tx-24 mg-b-1 mg-b-lg-1">تقارير الرحلات</h2>
        <p class="mg-b-0">ملخص الرحلات، المسافات، والمصاريف</p>
    </div>
</div>
@endsection

@section('content')
<div class="row row-sm mt-4">
    <div class="col-xl-12">
        <div class="card shadow-lg">
            <div class="card-body">
                <h6 class="mb-3 tx-12 text-muted">قائمة الرحلات المسجلة</h6>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الشاحنة</th>
                            <th>السائق</th>
                            <th>نقطة البداية</th>
                            <th>نقطة النهاية</th>
                            <th>التاريخ</th>
                            <th>المصاريف</th>
                            <th>الإيرادات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trips ?? [] as $trip)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $trip->truck->plate_number ?? '-' }}</td>
                            <td>{{ $trip->driver->name ?? '-' }}</td>
                            <td>{{ $trip->start_point }}</td>
                            <td>{{ $trip->end_point }}</td>
                            <td>{{ $trip->trip_date }}</td>
                            <td>{{ $trip->driver_expenses + $trip->fuel_cost + $trip->other_expenses }}</td>
                            <td>{{ $trip->total_amount }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">لا توجد رحلات</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <!-- لاحقًا ممكن تضيف تصفية حسب التاريخ أو الشاحنة -->
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<!-- أي JS إضافي خاص بالتقارير -->
@endsection
