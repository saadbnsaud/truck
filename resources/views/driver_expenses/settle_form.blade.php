@extends('layouts.master')

@section('title', 'تسوية للسائق ' . $driver->name)
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">تسوية شهر {{ $month }} / {{ $year }} للسائق: {{ $driver->name }}</h2>

    <ul class="list-group mb-3">
        <li class="list-group-item">عدد الردود: <strong>{{ $tripCount }}</strong></li>
        <li class="list-group-item">المكافأة عن الردود: <strong>{{ number_format($bonus, 2) }}</strong></li>
        <li class="list-group-item">العهدة الشهرية: <strong>{{ number_format($allowance, 2) }}</strong></li>
        <li class="list-group-item">
            المستحق النهائي:
            <strong class="{{ $final < 0 ? 'text-danger' : 'text-success' }}">
                {{ number_format($final, 2) }}
            </strong>
        </li>
    </ul>

    @if($final < 0)
        <div class="alert alert-danger">⚠️ لا يمكن إجراء التسوية لأن السائق مدين.</div>
    @else
@csrf
<input type="hidden" id="expense_id" value="{{ $expense_id }}">

<button id="settle-btn" class="btn btn-success">إتمام التسوية الآن ✅</button>

<div id="settle-result" class="mt-3"></div>



    @endif
</div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
 
$(document).ready(function() {
    $('#settle-btn').click(function() {
        let expense_id = $('#expense_id').val();

        $.ajax({
            url: '{{ route("driver-expenses.settle-final") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                expense_id: expense_id
            },
            success: function(response) {
                // ✅ إظهار رسالة نجاح (مؤقتة)
                $('#settle-result').html('<div class="alert alert-success">تمت المخالصة مع السائق بنجاح ✅</div>');

                // ✅ تعطيل الزر
                $('#settle-btn').prop('disabled', true);

                // ✅ إعادة التوجيه بعد ثانيتين
                setTimeout(function() {
                    window.location.href = '{{ route("driver-expenses.summary", ["month" => $month, "year" => $year]) }}';
                }, 2000);
            },
            error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                let message = errors ? Object.values(errors).join('<br>') : 'حدث خطأ ما';
                $('#settle-result').html('<div class="alert alert-danger">' + message + '</div>');
            }
        });
    });
});
</script>

 

