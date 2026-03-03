@extends('layouts.master')

@section('title', 'قائمة الحركات')

@section('css')
<link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
<link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
@endsection

@section('content')
<div class="container">
    <h2 class="my-3">قائمة الحركات</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('warehouse-transactions.create-in') }}" class="btn btn-success">➕ إضافة للمخزون</a>
        <a href="{{ route('warehouse-transactions.create-out') }}" class="btn btn-warning">➖ صرف من المخزون</a>
    </div>

    <div class="table-responsive">
        <table id="transactionsTable" class="table table-bordered table-striped" style="text-align: center;">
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
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $key => $transaction)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $transaction->item->name ?? '-' }}</td>
                    <td>{{ $transaction->truck->plate_number ?? '-' }}</td>
                    <td>{{ $transaction->quantity }} {{ $transaction->item->unit ?? '' }}</td>
                    <td>
                        @if($transaction->transaction_type == 'in')
                            <span class="badge bg-success">إضافة</span>
                        @elseif($transaction->transaction_type == 'out')
                            <span class="badge bg-danger">صرف</span>
                        @else
                            <span class="badge bg-warning">تسوية</span>
                        @endif
                    </td>
                    <td>
                        @if($transaction->source == 'warehouse')
                            من المستودع
                        @elseif($transaction->source == 'external')
                            شراء خارجي
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $transaction->invoice_number ?? '-' }}</td>
                    <td>{{ $transaction->date }}</td>
                    <td>
                        <a href="{{ route('warehouse-transactions.edit', $transaction->id) }}" class="btn btn-primary btn-sm">تعديل</a>
                        <form action="{{ route('warehouse-transactions.destroy', $transaction->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('متأكد من الحذف؟')">حذف</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection

@section('js')
<script src="{{ URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    $(document).ready(function () {
        $('#transactionsTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [5, 10, 20, 50, 100],
            language: {
                search: "🔍 بحث:",
                paginate: {
                    previous: "السابق",
                    next: "التالي"
                },
                lengthMenu: "عرض _MENU_ نتيجة",
                info: "عرض _START_ إلى _END_ من أصل _TOTAL_ نتيجة",
                emptyTable: "لا توجد بيانات متاحة"
            }
        });
    });
</script>
@endsection
