@extends('layouts.master')

@section('title', '📊 التقرير الشهري للسائقين')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">📊 التقرير الشهري للسائقين</h2>

        <a href="http://127.0.0.1:8000/driver-expenses/create" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> إضافة عهدة سائق
        </a>

        <form id="driver-search-form" method="GET" action="{{ route('driver-expenses.summary') }}" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="driver_name" id="driver_name" value="{{ request('driver_name') }}" class="form-control" placeholder="🔍 ابحث باسم السائق...">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary" type="submit">بحث</button>
                </div>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('driver-expenses.summary') }}" class="form-inline mb-3">
            <label for="month" class="mr-2">الشهر:</label>
            <input type="number" name="month" value="{{ $month }}" min="1" max="12" class="form-control mr-2">

            <label for="year" class="mr-2">السنة:</label>
            <input type="number" name="year" value="{{ $year }}" class="form-control mr-2">

            <button type="submit" class="btn btn-primary">تصفية</button>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>السائق</th>
                    <th>عدد الردود</th>
                    <th>المكافأة عن الردود</th>
                    <th>العهدة الشهرية</th>
                    <th>المستحق النهائي</th>
                    <th>تسوية</th>
                    <th>بواسطة</th>
                </tr>
            </thead>
            <tbody>
                @foreach($report as $row)
                    <tr>
                        <td>{{ $row['driver'] }}</td>
                        <td>{{ $row['trips'] }}</td>
                        <td>{{ number_format($row['bonus'], 2) }}</td>
                        <td>{{ number_format($row['allowance'], 2) }}</td>
                        <td><strong>{{ number_format($row['final'], 2) }}</strong></td>
                        <td>
                            @if(empty($row['settled_at']))
                                <a href="{{ url('/driver-expenses/settle-form?driver_id=' . $row['driver_id'] . '&month=' . $month . '&year=' . $year) }}" class="btn btn-sm btn-warning">
                                    تسوية
                                </a>
                            @else
                                <span class="text-success">تمت ✅</span>
                            @endif
                        </td>
                        <td>
                            {{ $row['settled_by'] ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
