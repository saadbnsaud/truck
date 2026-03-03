[<!-- main-sidebar -->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header active">
        <a class="desktop-logo logo-light active" href="{{ url('/index') }}">
            <img src="{{ URL::asset('assets/img/brand/logo.png') }}" class="main-logo" alt="logo">
        </a>
        <a class="desktop-logo logo-dark active" href="{{ url('/index') }}">
            <img src="{{ URL::asset('assets/img/brand/logo-white.png') }}" class="main-logo dark-theme" alt="logo">
        </a>
        <a class="logo-icon mobile-logo icon-light active" href="{{ url('/index') }}">
            <img src="{{ URL::asset('assets/img/brand/favicon.png') }}" class="logo-icon" alt="logo">
        </a>
        <a class="logo-icon mobile-logo icon-dark active" href="{{ url('/index') }}">
            <img src="{{ URL::asset('assets/img/brand/favicon-white.png') }}" class="logo-icon dark-theme" alt="logo">
        </a>
    </div>

    <div class="main-sidemenu">
        <div class="app-sidebar__user clearfix">
            <div class="dropdown user-pro-body">
                <div>
                    <img alt="user-img" class="avatar avatar-xl brround"
                        src="{{ URL::asset('assets/img/faces/6.jpg') }}">
                    <span class="avatar-status profile-status bg-green"></span>
                </div>
                @if(Auth::check())
                    <div class="user-info">
                        <h4 class="font-weight-semibold mt-3 mb-0">{{ Auth::user()->name }}</h4>
                        <span class="mb-0 text-muted">{{ Auth::user()->email }}</span>
                    </div>
                @endif
            </div>
        </div>

        <ul class="side-menu">

            {{-- الرئيسية --}}
            <li class="slide">
                <a class="side-menu__item" href="{{ url('/home') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24">
                        <path d="M0 0h24v24H0V0z" fill="none" />
                        <path d="M3 13h8V3H3v10zm2-8h4v6H5V5zM13 3v6h8V3h-8zM13 11h8v10h-8V11zM3 21h8v-6H3v6z" />
                    </svg>
                    <span class="side-menu__label">الرئيسية</span>
                </a>
            </li>

            @if(Auth::check())

                @if(in_array('admin', Auth::user()->roles_name ?? []))

                    {{-- المستخدمين --}}
                    <li class="slide">
                        <a class="side-menu__item" data-toggle="slide" href="javascript:void(0);">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20l9-5-9-5-9 5 9 5z" />
                                <path d="M12 12v8" />
                                <path d="M12 12l-9-5" />
                                <path d="M21 7l-9 5" />
                            </svg>
                            <span class="side-menu__label">المستخدمين</span>
                            <i class="angle fa fa-angle-left"></i>
                        </a>
                        <ul class="slide-menu">
                            @can('قائمة المستخدمين')
                                <li><a class="slide-item" href="{{ url('/users') }}">قائمة المستخدمين</a></li>
                            @endcan
                            @can('صلاحيات المستخدمين')
                                <li><a class="slide-item" href="{{ url('/roles') }}">صلاحيات المستخدمين</a></li>
                            @endcan
                        </ul>
                    </li>

                    {{-- الشاحنات --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('trucks.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 13h2v-2H3v2zm4 0h2v-2H7v2zm4 0h2v-2h-2v2zm4 0h2v-2h-2v2zm4 0h2v-2h-2v2z" />
                                <path d="M2 16h20v4H2z" />
                            </svg>
                            <span class="side-menu__label">الشاحنات</span>
                        </a>
                    </li>

                    {{-- السائقين --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('drivers.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2a4 4 0 0 1 4 4v1a4 4 0 0 1-8 0V6a4 4 0 0 1 4-4z" />
                                <path d="M6 22v-2a4 4 0 0 1 8 0v2" />
                            </svg>
                            <span class="side-menu__label">السائقين</span>
                        </a>
                    </li>

                @endif

                {{-- الرحلات --}}
                <li class="slide">
                    <a class="side-menu__item" href="{{ route('trips.index') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 13h2v-2H3v2zm4 0h2v-2H7v2zm4 0h2v-2h-2v2zm4 0h2v-2h-2v2zm4 0h2v-2h-2v2z" />
                            <path d="M2 16h20v4H2z" />
                        </svg>
                        <span class="side-menu__label">الرحلات</span>
                    </a>
                </li>

                @if(in_array('admin', Auth::user()->roles_name ?? []))

                    {{-- الشركات المتعاقدة --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('rental-companies.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 4h18v18H3z" />
                            </svg>
                            <span class="side-menu__label">الشركات المتعاقدة</span>
                        </a>
                    </li>
                    {{-- حركات مالية / رواتب --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('salaries.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 1v22M5 6h14M5 18h14" />
                            </svg>
                            <span class="side-menu__label">الرواتب</span>
                        </a>
                    </li>


                    {{-- السجل المالي للشركة --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('financial.report') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3h18v18H3z" />
                                <path d="M3 9h18M9 3v18" />
                            </svg>
                            <span class="side-menu__label">السجل المالي</span>
                        </a>
                    </li>

                    {{-- الأصناف --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('warehouse-items.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path d="M3 10h18" />
                            </svg>
                            <span class="side-menu__label">الأصناف</span>
                        </a>
                    </li>

                    {{-- حركات المخزن --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('warehouse-transactions.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6L9 17l-5-5" />
                            </svg>
                            <span class="side-menu__label">حركات المخزن</span>
                        </a>
                    </li>

 

                    {{-- الرصيد الافتتاحي --}}
                    <li class="slide">
                        <a class="side-menu__item" href="{{ route('account_movements.index') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="side-menu__icon" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4l3 3" />
                            </svg>
                            <span class="side-menu__label">الرصيد الافتتاحي</span>
                        </a>
                    </li>



                @endif
            @endif
        </ul>
    </div>
</aside>
<!-- main-sidebar -->
]