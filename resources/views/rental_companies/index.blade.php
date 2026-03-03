<!-- resources/views/rental_companies/index.blade.php -->

@extends('layouts.master')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>قائمة شركات التأجير</h1>
            <a href="{{ route('rental-companies.create') }}" class="btn btn-primary">
                + إضافة شركة
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($companies->isEmpty())
            <div class="alert alert-info">لا توجد شركات حتى الآن.</div>
        @else
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الشركة</th>
                        <th>رقم العقد</th>
                        <th>شخص التواصل</th>
                        <th>رقم الجوال</th>
                        <th>البريد الإلكتروني</th>
                        <th>العنوان</th>
                        <th>تاريخ الإضافة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($companies as $company)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->contract_number ?? '-' }}</td>
                            <td>{{ $company->contact_person ?? '-' }}</td>
                            <td>{{ $company->phone ?? '-' }}</td>
                            <td>{{ $company->email ?? '-' }}</td>
                            <td>{{ $company->address ?? '-' }}</td>
                            <td>{{ $company->created_at->format('Y-m-d') }}</td>
                            <td>
                                <a href="{{ route('rental-companies.edit', $company->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                                <form action="{{ route('rental-companies.destroy', $company->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
