@extends('layouts.master')

@section('content')
    <div class="container">
        <h2 class="mb-4">عدد الرحلات لكل شركة</h2>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>اسم الشركة</th>
                    <th>عدد الرحلات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $company)
                    <tr>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->trips_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">لا توجد شركات.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
