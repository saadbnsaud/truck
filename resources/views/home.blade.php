@extends('layouts.master')

@section('title', 'لوحة التحكم - برنامج الفواتير')

@section('css')
    <link href="{{ URL::asset('assets/plugins/owl-carousel/owl.carousel.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/jqvmap/jqvmap.min.css') }}" rel="stylesheet">
@endsection

@section('page-header')
    <!-- breadcrumb -->
@endsection

@section('content')
<div class="main-content">
    <div class="container-fluid">

        <!-- إحصائيات الرحلات (اليوم، الأسبوع، الشهر) -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-light shadow text-center">
                    <h6 class="text-muted">🚚 رحلات اليوم</h6>
                    <h3 class="text-info">{{ $todayTrips }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-light shadow text-center">
                    <h6 class="text-muted">📅 رحلات الأسبوع</h6>
                    <h3 class="text-warning">{{ $weekTrips }}</h3>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-light shadow text-center">
                    <h6 class="text-muted">🗓️ رحلات الشهر</h6>
                    <h3 class="text-primary">{{ $monthTrips }}</h3>
                </div>
            </div>
        </div>

        <!-- نسبة استخدام الشاحنات -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card bg-light shadow text-center">
                    <h6 class="text-muted">📊 نسبة استخدام الشاحنات هذا الشهر</h6>
                    <h2 class="text-success">{{ $truckUsagePercentage }}%</h2>
                    <p class="text-muted">
                        {{ $usedTrucks }} من {{ $totalTrucks }} شاحنة تم استخدامها
                    </p>
                </div>
            </div>
        </div>

        <!-- تقارير رئيسية -->
        <div class="row mt-4">
            <!-- تقرير الشاحنات -->
            <div class="col-md-6 mb-4">
                <div class="card bg-info-gradient shadow-lg overflow-hidden sales-card">
                    <div class="p-3">
                        <h6 class="tx-12 text-white mb-3">📊 تقارير الشاحنات</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="tx-20 font-weight-bold mb-1 text-white">عرض التقرير</h4>
                                <p class="tx-12 text-white op-7 mb-0">الرحلات - المصاريف - الإيرادات</p>
                            </div>
                            <a href="{{ route('reports.trucks') }}" class="btn btn-light btn-sm rounded-pill">
                                <i class="fas fa-truck"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- تقرير المخزون -->
            <div class="col-md-6 mb-4">
                <div class="card bg-danger-gradient shadow-lg overflow-hidden sales-card">
                    <div class="p-3">
                        <h6 class="tx-12 text-white mb-3">💰 تقارير المخزون</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="tx-20 font-weight-bold mb-1 text-white">عرض التقرير</h4>
                                <p class="tx-12 text-white op-7 mb-0">الإضافة - الصرف - المخزون الحالي</p>
                            </div>
                            <a href="{{ route('reports.warehouse') }}" class="btn btn-light btn-sm rounded-pill">
                                <i class="fas fa-warehouse"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- تقارير إضافية -->
        <div class="row mt-4">
            <!-- التقرير السنوي للسائقين -->
            <div class="col-md-6 mb-4">
                <div class="card bg-success-gradient shadow-lg overflow-hidden sales-card">
                    <div class="p-3">
                        <h6 class="tx-12 text-white mb-3">📅 التقرير السنوي للسائقين</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="tx-20 font-weight-bold mb-1 text-white">عرض تقرير السنة</h4>
                                <p class="tx-12 text-white op-7 mb-0">رحلات + مكافآت + عهد + حالة التسويات</p>
                            </div>
                            <a href="{{ route('driver-expenses.yearly-summary') }}" class="btn btn-light btn-sm rounded-pill">
                                <i class="fas fa-calendar-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- تقرير رحلات الشركات -->
            <div class="col-md-6 mb-4">
                <div class="card bg-primary-gradient shadow-lg overflow-hidden sales-card">
                    <div class="p-3">
                        <h6 class="tx-12 text-white mb-3">🏢 رحلات الشركات</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="tx-20 font-weight-bold mb-1 text-white">عرض تقرير الرحلات</h4>
                                <p class="tx-12 text-white op-7 mb-0">عدد الرحلات لكل شركة</p>
                            </div>
                            <a href="{{ route('companies.trip-counts') }}" class="btn btn-light btn-sm rounded-pill">
                                <i class="fas fa-calendar-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- container-fluid -->
</div> <!-- main-content -->
@endsection

@section('js')
    <script src="{{ URL::asset('assets/plugins/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/raphael/raphael.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jquery.flot/jquery.flot.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jquery.flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jquery.flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jquery.flot/jquery.flot.categories.js') }}"></script>
    <script src="{{ URL::asset('assets/js/dashboard.sampledata.js') }}"></script>
    <script src="{{ URL::asset('assets/js/chart.flot.sampledata.js') }}"></script>
    <script src="{{ URL::asset('assets/js/apexcharts.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
    <script src="{{ URL::asset('assets/js/jquery.vmap.sampledata.js') }}"></script>
    <script src="{{ URL::asset('assets/js/modal-popup.js') }}"></script>
    <script src="{{ URL::asset('assets/js/index.js') }}"></script>
@endsection
