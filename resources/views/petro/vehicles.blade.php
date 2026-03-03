@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2>🚗 المركبات من PetroApp</h2>

    @if(isset($vehicles['error']))
        <div class="alert alert-danger">{{ $vehicles['error'] }}</div>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>اسم المركبة</th>
                    <th>النوع</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle['id'] ?? '-' }}</td>
                        <td>{{ $vehicle['name'] ?? '-' }}</td>
                        <td>{{ $vehicle['type'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
