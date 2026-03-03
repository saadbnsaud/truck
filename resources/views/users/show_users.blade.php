@extends('layouts.master')

@section('title')
    المستخدمين - مورا سوفت للادارة الفواتير
@stop

@section('css')
    <!-- Notify -->
    <link href="{{ URL::asset('assets/plugins/notify/css/notifIt.css') }}" rel="stylesheet" />

    <style>
        .user-card {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            background-color: #f8f9fa;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .user-card h5 {
            font-size: 20px;
            font-weight: bold;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
    </style>
@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">المستخدمين</h4>
                <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ المستخدمين</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row row-sm">
        <div class="col-md-12">
            <div class="mb-3 text-right">
                @can('اضافة مستخدم')
                    <a class="btn btn-primary btn-sm" href="{{ route('users.create') }}">اضافة مستخدم</a>
                @endcan
            </div>

            <div id="users-container">
                @if($data->count())
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>اسم المستخدم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الحالة</th>
                                    <th>الصلاحيات</th>
                                    <th>العمليات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $index => $user)
                                    <tr>
                                        <td>{{ ($data->currentPage() - 1) * $data->perPage() + $index + 1 }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if ($user->status == 'مفعل')
                                                <span class="text-success">مفعل</span>
                                            @else
                                                <span class="text-danger">غير مفعل</span>
                                            @endif
                                        </td>
                                        <td>
                                            @foreach ($user->getRoleNames() as $role)
                                                <span class="badge badge-success">{{ $role }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            @can('تعديل مستخدم')
                                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-info btn-sm">تعديل</a>
                                            @endcan

                                            @can('حذف مستخدم')
                                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modaldemo8"
                                                    data-user_id="{{ $user->id }}" data-username="{{ $user->name }}">حذف</button>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="pagination-wrapper">
                        {{ $data->links('pagination::bootstrap-4') }}
                    </div>
                @else
                    <div class="alert alert-info">لا يوجد مستخدمين.</div>
                @endif
            </div>

        </div>
    </div>

    <!-- Modal الحذف -->
    <div class="modal fade" id="modaldemo8" tabindex="-1" role="dialog" aria-labelledby="deleteUserModal"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form action="{{ route('users.destroy', 'test') }}" method="POST">
                @method('DELETE')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title">حذف المستخدم</h6>
                        <button type="button" class="close" data-dismiss="modal" aria-label="اغلاق">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>هل أنت متأكد أنك تريد حذف هذا المستخدم؟</p>
                        <input type="hidden" name="user_id" id="user_id">
                        <input type="text" class="form-control" id="username" readonly>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('js')
    <!-- Notify -->
    <script src="{{ URL::asset('assets/plugins/notify/js/notifIt.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/notify/js/notifit-custom.js') }}"></script>

    <script>
        // فتح مودال الحذف
        $('#modaldemo8').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var user_id = button.data('user_id');
            var username = button.data('username');
            var modal = $(this);
            modal.find('#user_id').val(user_id);
            modal.find('#username').val(username);
        });

        // التنقل عبر AJAX مع تأثير سلس
        $(document).on('click', '.pagination a', function (e) {
            e.preventDefault();
            let url = $(this).attr('href');

            $('#users-container').fadeTo(100, 0.3);

            $.ajax({
                url: url,
                type: 'GET',
                success: function (response) {
                    const newContent = $(response).find('#users-container').html();
                    $('#users-container').html(newContent).fadeTo(200, 1);
                },
                error: function () {
                    alert('حدث خطأ أثناء تحميل الصفحة، حاول مرة أخرى.');
                    $('#users-container').fadeTo(200, 1);
                }
            });
        });
    </script>
@endsection
