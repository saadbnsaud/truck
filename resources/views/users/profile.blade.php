@extends('layouts.master')
@section('css')
<!-- Internal Nice-select css  -->
<link href="{{URL::asset('assets/plugins/jquery-nice-select/css/nice-select.css')}}" rel="stylesheet" />
@section('title')
اضافة مستخدم - كيان للادارة القانونية
@stop


@endsection
@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">المستخدمين</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ اضافة
                مستخدم</span>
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
            <strong>خطا</strong>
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
                </div><br>
                <form class="parsley-style-1" id="selectForm2" autocomplete="off" name="selectForm2"
                    action="{{url('profile')}}" method="post">
                    {{csrf_field()}}

                    <div class="">
                    @if (session('message'))
                           <p class="alert alert-success">{{session('message')}}</p>
                           @endif

                           @if ($errors->any())
                           <ul class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                            <li class="text-danger">{{$error}}</li>
                            @endforeach
                           </ul>
                           @endif
                        <div class="row mg-b-20">



                        <div class="row">
    <!-- بطاقة البيانات القابلة للتحرير -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="fas fa-edit"></i> البيانات القابلة للتعديل</h5>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>اسم المستخدم: <span class="tx-danger">*</span></label>
                    <input class="form-control" name="name" required type="text" value="{{ Auth::user()->name }}">
                </div>

                <div class="form-group">
                    <label>الجوال: <span class="tx-danger">*</span></label>
                    <input class="form-control" name="phone" required type="text" value="{{ Auth::user()->userDetail->phone ?? '' }}">
                </div>

                 
            </div>
        </div>
    </div>

    <!-- بطاقة البيانات للقراءة فقط -->
    <div class="col-md-12 mt-3">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5><i class="fas fa-lock"></i> البيانات للقراءة فقط</h5>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>البريد الإلكتروني: <span class="tx-danger">*</span></label>
                    <input class="form-control" name="email" required type="email" readonly value="{{ Auth::user()->email }}">
                </div>

 
 
            </div>
        </div>
    </div>
</div>

 

                    <div class="col-xs-12 col-sm-12 col-md-12 text-center">
                        <button class="btn btn-main-primary pd-x-20" type="submit">تاكيد</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- row closed -->
</div>
<!-- Container closed -->
</div>
<!-- main-content closed -->
@endsection
@section('js')


<!-- Internal Nice-select js-->
<script src="{{URL::asset('assets/plugins/jquery-nice-select/js/jquery.nice-select.js')}}"></script>
<script src="{{URL::asset('assets/plugins/jquery-nice-select/js/nice-select.js')}}"></script>

<!--Internal  Parsley.min js -->
<script src="{{URL::asset('assets/plugins/parsleyjs/parsley.min.js')}}"></script>
<!-- Internal Form-validation js -->
<script src="{{URL::asset('assets/js/form-validation.js')}}"></script>
@endsection
