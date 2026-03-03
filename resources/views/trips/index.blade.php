@extends('layouts.master')

@section('content')
<div class="container">
    <h2 class="mb-4">قائمة الرحلات</h2>

    <a href="{{ route('trips.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> إضافة رحلة جديدة
    </a>

    <table class="table table-bordered table-striped table-hover">
        <thead class="thead-dark">
            <tr>
                <th>الشاحنة</th>
                <th>الشركة</th>
                <th>السائق</th>
                <th>نقطة البداية</th>
                <th>نقطة النهاية</th>
                <th>التاريخ</th>
                <th>الإجمالي</th>
                <th>إجمالي المصاريف</th>
                <th>الحالة</th>
                <th>أنشأ الرحلة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trips as $trip)
                <tr>
                    <td>{{ $trip->truck->plate_number }}</td>
                    <td>{{ optional($trip->company)->name ?? '-' }}</td>
                    <td>{{ $trip->driver->name }}</td>
                    <td>{{ $trip->start_point }}</td>
                    <td>{{ $trip->end_point }}</td>
                    <td>{{ $trip->trip_date }}</td>
                    <td>{{ $trip->total_amount }}</td>
                    <td>{{ number_format($trip->total_expenses, 2) }} ريال</td>
                    <td>
                        @if($trip->status === 'closed' && $trip->closed_at)
                            <span class="badge badge-secondary">
                                مغلقة منذ {{ \Carbon\Carbon::parse($trip->closed_at)->format('d-m-Y H:i') }}
                            </span>
                        @else
                            <span class="badge badge-success">مفتوحة</span>
                        @endif
                    </td>
                    <td>{{ $trip->creator->name ?? '-' }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button"
                                    id="dropdownMenuButton{{ $trip->id }}"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cogs"></i> الإجراءات
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton{{ $trip->id }}">
                                @if($trip->status === 'open' || auth()->user()->isAdmin())
                                    <a class="dropdown-item" href="{{ route('trips.edit', $trip->id) }}">
                                        <i class="fas fa-edit"></i> تعديل
                                    </a>
                                @endif

                                <a class="dropdown-item" href="{{ route('trip-expenses.index', $trip->id) }}">
                                    <i class="fas fa-receipt"></i> المصاريف
                                </a>

                                @if($trip->status == 'open')
                                    <form action="{{ route('trips.close', $trip->id) }}" method="POST" onsubmit="return confirm('هل تريد إغلاق الرحلة؟')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="dropdown-item" type="submit">
                                            <i class="fas fa-lock"></i> إغلاق الرحلة
                                        </button>
                                    </form>
                                @endif

                                @if($trip->status == 'open' || in_array('admin', auth()->user()->roles_name ?? []))
                                    <form action="{{ route('trips.destroy', $trip->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dropdown-item text-danger" type="submit">
                                            <i class="fas fa-trash-alt"></i> حذف
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
