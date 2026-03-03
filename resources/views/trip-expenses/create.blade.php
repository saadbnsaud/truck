@extends('layouts.master')

@section('content')
<div class="container">
    <h1>إضافة مصروف جديد</h1>

        <form action="{{ route('trip-expenses.store', $trip->id) }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="expense_type_id">نوع المصروف</label>
        <select name="expense_type_id" class="form-control" required>
            <option value="">-- اختر نوع المصروف --</option>
            @foreach($expenseTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="description">الوصف</label>
        <input type="text" name="description" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="amount">المبلغ</label>
        <input type="number" name="amount" class="form-control" step="0.01" required>
    </div>

    <div class="form-group">
        <label for="expense_date">تاريخ المصروف</label>
        <input type="date" name="expense_date" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">حفظ</button>
</form>

</div>
@endsection
