@extends('layouts.master')

@section('css')
    <!-- Internal Nice-select css -->
    <link href="{{ URL::asset('assets/plugins/jquery-nice-select/css/nice-select.css') }}" rel="stylesheet" />
@endsection

@section('title')
تعديل مستخدم - كيان للادارة القانونية
@stop

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">المستخدمين</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل مستخدم</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- row -->
    <div class="row">
        <div class="col-lg-12 col-md-12">

            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <button aria-label="Close" class="close" data-dismiss="alert" type="button">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <strong>خطأ</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="col-lg-12 margin-tb">
                        <div class="pull-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('users.index') }}">رجوع</a>
                        </div>
                    </div>
                    <br>

                    {!! Form::model($user, ['method' => 'PATCH', 'route' => ['users.update', $user->id]]) !!}

                    <div class="row mg-b-20">
                        <div class="parsley-input col-md-6">
                            <label>اسم المستخدم: <span class="tx-danger">*</span></label>
                            {!! Form::text('name', null, ['class' => 'form-control', 'required']) !!}
                        </div>

                        <div class="parsley-input col-md-6">
                            <label>البريد الإلكتروني: <span class="tx-danger">*</span></label>
                            {!! Form::email('email', null, ['class' => 'form-control', 'required']) !!}
                        </div>

                        <div class="parsley-input col-md-6 mg-t-20">
                            <label>السجل المدني:</label>
                            {!! Form::text('civil_registry', null, ['class' => 'form-control', 'required']) !!}
                        </div>

                        <div class="parsley-input col-md-6 mg-t-20">
                            <label>رقم الجوال:</label>
                            {!! Form::text('phone', null, ['class' => 'form-control', 'required']) !!}
                        </div>
                    </div>

                    <div class="row mg-b-20">
                        <div class="parsley-input col-md-6">
                            <label>كلمة المرور (اتركها فارغة إن لم ترغب بالتغيير):</label>
                            {!! Form::password('password', ['class' => 'form-control']) !!}
                        </div>

                        <div class="parsley-input col-md-6">
                            <label>تأكيد كلمة المرور:</label>
                            {!! Form::password('confirm-password', ['class' => 'form-control']) !!}
                        </div>
                    </div>

                    <div class="row mg-b-20">
                        <div class="parsley-input col-md-6">
                            <label>الراتب الأساسي (ريال): <span class="tx-danger">*</span></label>
                            {!! Form::number('base_salary', null, ['class' => 'form-control', 'step' => '0.01', 'required']) !!}
                        </div>
                    </div>

                    <div class="row row-sm mg-b-20">
                        <div class="col-lg-6">
                            <label class="form-label">حالة المستخدم</label>
                            <select name="status" class="form-control" required>
                                <option value="">-- اختر حالة المستخدم --</option>
                                <option value="مفعل">مفعل</option>
                                <option value="غير مفعل">غير مفعل</option>
                            </select>
                        </div>
                    </div>


                    <div class="row mg-b-20">
                        <div class="col-md-12">
                            <label>صلاحيات المستخدم:</label>
                            {!! Form::select('roles_name[]', $roles, $userRole, ['class' => 'form-control', 'multiple']) !!}
                        </div>
                    </div>

                    <div class="text-center">
                        <button class="btn btn-main-primary pd-x-20" type="submit">تحديث</button>
                    </div>

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    <!-- row closed -->
@endsection

@section('js')
    <!-- Internal Nice-select js -->
    <script src="{{ URL::asset('assets/plugins/jquery-nice-select/js/jquery.nice-select.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jquery-nice-select/js/nice-select.js') }}"></script>

    <!-- Parsley JS -->
    <script src="{{ URL::asset('assets/plugins/parsleyjs/parsley.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/form-validation.js') }}"></script>
@endsection