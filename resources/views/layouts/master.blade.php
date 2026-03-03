<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="Description" content="Bootstrap Responsive Admin Web Dashboard HTML5 Template">
    <meta name="Author" content="Spruko Technologies Private Limited">
    <meta name="Keywords"
        content="admin, admin dashboard, admin template, bootstrap 4 admin, dashboard html, etc.">

    <!-- ✅ Bootstrap 4.6.2 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/css/bootstrap.min.css">

    @include('layouts.head')
</head>

<body class="main-body app sidebar-mini">

    <!-- Loader -->
    <div id="global-loader">
        <img src="{{ URL::asset('assets/img/loader.svg') }}" class="loader-img" alt="Loader">
    </div>
    <!-- /Loader -->

    @include('layouts.main-sidebar')

    <!-- main-content -->
    <div class="main-content app-content">
        @include('layouts.main-header')

        <!-- container -->
        <div class="container-fluid">
            @yield('page-header')
            @yield('content')
            @include('layouts.sidebar')
            @include('layouts.models')
            @include('layouts.footer')
            @include('layouts.footer-scripts')
            @stack('scripts')
        </div>
        <!-- /container -->

    </div>
    <!-- /main-content -->

    <!-- ✅ jQuery + Popper.js + Bootstrap 4.6.2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/js/bootstrap.min.js"></script>

    <!-- Auto-refresh for notifications (optional) -->
    <script>
        setInterval(function () {
            $("#notifications_count").load(window.location.href + " #notifications_count");
            $("#unreadNotifications").load(window.location.href + " #unreadNotifications");
        }, 5000);
    </script>

</body>
</html>
