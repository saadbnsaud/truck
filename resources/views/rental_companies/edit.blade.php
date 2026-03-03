@extends('layouts.master')

@section('content')
    <div class="container">
        <h1 class="mb-4">تعديل بيانات الشركة</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>حدثت أخطاء:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rental-companies.update', $company->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">اسم الشركة</label>
                <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="contract_number" class="form-label">رقم العقد</label>
                <input type="text" name="contract_number" id="contract_number" value="{{ old('contract_number', $company->contract_number) }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="contact_person" class="form-label">شخص التواصل</label>
                <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person', $company->contact_person) }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">رقم الجوال</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $company->phone) }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" id="email" value="{{ old('email', $company->email) }}" class="form-control">
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">العنوان</label>
                <textarea name="address" id="address" class="form-control">{{ old('address', $company->address) }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">تحديث</button>
            <a href="{{ route('rental-companies.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection
