@extends('layouts.master')

@section('title', "📈 الحساب الختامي للسائق {$driver->name} في السنة {$year}")

@section('content')
<div class="container mt-4">
    <h2>📈 الحساب الختامي للسائق {{ $driver->name }} للسنة {{ $year }}</h2>

    <div class="alert {{ $totalFinal >= 0 ? 'alert-success' : 'alert-danger' }}">
        <h4>الرصيد النهائي للسنة:</h4>
        <p style="font-size: 24px; font-weight: bold;">
            {{ number_format($totalFinal, 2) }} 
            @if($totalFinal >= 0)
                ريال (فائض)
            @else
                ريال (مدين)
            @endif
        </p>
    </div>

    <a href="{{ route('driver-expenses.yearly-summary', ['year' => $year]) }}" class="btn btn-secondary">
        العودة للتقرير السنوي
    </a>
</div>
@endsection
