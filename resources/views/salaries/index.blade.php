@extends('layouts.master')

@section('title', 'الرواتب')

@section('css')
    <style>
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            direction: rtl;
        }

        .modal-title {
            flex: 1;
            text-align: right;
        }

        .modal-body label {
            display: block;
            text-align: right;
        }

        .modal-body textarea,
        .modal-body select {
            direction: rtl;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4">

        @php
            $paymentMethods = [
                'cash' => 'كاش',
                'transfer' => 'تحويل',
                'cheque' => 'شيك',
            ];

            $isOpen = $groupedSalaries->has($currentMonth) 
                && optional($groupedSalaries[$currentMonth]->first()->salaryPeriod)->status === 'open';
        @endphp

        {{-- زر فتح الشهر الجديد --}}
        @if (!$alreadyGenerated)
            <form action="{{ route('salaries.generate') }}" method="POST" class="mb-3">
                @csrf
                <button type="submit" class="btn btn-primary">
                    📅 فتح شهر {{ $currentMonth }}
                </button>
            </form>
        @endif

        {{-- عرض الرسائل --}}
        @foreach (['success', 'info', 'error'] as $msg)
            @if(session($msg))
                <div class="alert alert-{{ $msg == 'error' ? 'danger' : $msg }} text-center">
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach

        {{-- عرض الرواتب حسب الأشهر --}}
        <div id="salaryAccordion">
            @foreach ($groupedSalaries as $month => $monthSalaries)
                @php
                    $status = optional($monthSalaries->first()->salaryPeriod)->status;
                @endphp
                <div class="card">
                    <div class="card-header" id="heading-{{ $month }}">
                        <h5 class="mb-0">
                            <button class="btn btn-link collapsed" type="button" data-toggle="collapse"
                                data-target="#collapse-{{ $month }}" aria-expanded="false"
                                aria-controls="collapse-{{ $month }}">
                                رواتب شهر {{ $month }} ({{ $monthSalaries->count() }} موظف)
                                -
                                @if($status === 'open')
                                    <span class="badge badge-success">مفتوح</span>
                                @elseif($status === 'closed')
                                    <span class="badge badge-secondary">مغلق</span>
                                @else
                                    <span class="badge badge-warning">غير محدد</span>
                                @endif
                            </button>
                        </h5>
                    </div>
                    <div id="collapse-{{ $month }}" class="collapse"
                        aria-labelledby="heading-{{ $month }}" data-parent="#salaryAccordion">
                        <div class="card-body p-0">
                            <table class="table table-bordered table-striped mb-0 text-center">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>الموظف</th>
                                        <th>المبلغ</th>
                                        <th>الحالة</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>استلام</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($monthSalaries as $salary)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $salary->user->name }}</td>
                                            <td>{{ number_format($salary->amount, 2) }} ريال</td>
                                            <td>
                                                @if($salary->status === 'pending')
                                                    <span class="badge badge-warning">معلق</span>
                                                @else
                                                    <span class="badge badge-success">
                                                        تم التسليم بتاريخ {{ \Carbon\Carbon::parse($salary->paid_at)->format('Y-m-d') }}
                                                        <br>
                                                        طريقة الدفع: {{ $paymentMethods[$salary->payment_method] ?? '-' }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($salary->created_at)->format('Y-m-d') }}</td>
                                            <td>
                                                @if($salary->status === 'pending')
                                                    <button class="btn btn-sm btn-success" data-toggle="modal"
                                                        data-target="#payModal-{{ $salary->id }}">
                                                        استلام
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>

                                        {{-- Modal الدفع --}}
                                        <div class="modal fade" id="payModal-{{ $salary->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <form method="POST" action="{{ route('salaries.pay', $salary->id) }}">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">تسليم الراتب: {{ $salary->user->name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label for="payment_method">طريقة الدفع</label>
                                                                <select name="payment_method" class="form-control" required>
                                                                    <option value="cash">كاش</option>
                                                                    <option value="transfer">تحويل</option>
                                                                    <option value="cheque">شيك</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="payment_note">ملاحظات</label>
                                                                <textarea name="payment_note" class="form-control" rows="3"></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-success">تأكيد التسليم</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
