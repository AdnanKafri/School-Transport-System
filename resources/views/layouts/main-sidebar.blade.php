<!-- main-sidebar -->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar sidebar-scroll">
    <div class="main-sidebar-header active">
        <a class="desktop-logo logo-light active" href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('/assets/img/dashboard1.png')}}" class="main-logo" alt="logo"></a>
        <a class="desktop-logo logo-dark active" href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/logo-white.png')}}" class="main-logo dark-theme" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-light active" href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/dashboard1.png')}}" class="logo-icon" alt="logo"></a>
        <a class="logo-icon mobile-logo icon-dark active" href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/favicon-white.png')}}" class="logo-icon dark-theme" alt="logo"></a>
    </div>
    <div class="main-sidemenu">
        <div class="app-sidebar__user clearfix">
            <div class="dropdown user-pro-body">
                <div class="">
                    <img alt="user-img" class="avatar avatar-xl brround" src="{{URL::asset('assets/img/login.jpg')}}"><span class="avatar-status profile-status bg-green"></span>
                </div>
                <div class="user-info">
                    <h4 class="font-weight-semibold mt-3 mb-0">{{ Auth::user()->name }}</h4>
                    <span class="mb-0 text-muted">{{ Auth::user()->email }}</span>
                </div>
            </div>
        </div>
        <ul class="side-menu">
            <li class="side-item side-item-category">مدرسة الأدهم الافتراضية</li>
            <li class="slide">
                <a class="side-menu__item" href="{{ url('/' . $page='home') }}">
                    <i class='bx bxs-home' style="color: #4e73df; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">الصفحة الرئيسية</span>
                </a>
            </li>
            <li class="side-item side-item-category">القسم الإداري</li>

            @can('students')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-graduation' style="color: #1cc88a; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة الطلاب</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('student management')
                    <li><a class="slide-item" href="{{ url('/' . $page='student') }}">الطلاب</a></li>
                    @endcan
                    @can('trashed student management')
                    <li><a class="slide-item" href="{{ url('/' . $page='all_trashed_student') }}">أرشيف الطلاب</a></li>
                    @endcan
                </ul>
            </li> 
            @endcan

            @can('drivers')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-user-badge' style="color: #36b9cc; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة السائقين</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('driver management')
                    <li><a class="slide-item" href="{{ url('/' . $page='driver') }}">السائقين</a></li>
                    @endcan
                    @can('trashed driver management')
                    <li><a class="slide-item" href="{{ url('/' . $page='all_trashed_driver') }}">أرشيف السائقين</a></li>
                    @endcan
                </ul>
            </li> 
            @endcan

            @can('buses')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-bus' style="color: #f6c23e; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة الباصات</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('buse management')
                    <li><a class="slide-item" href="{{ url('/' . $page='bus') }}">الباصات</a></li>
                    @endcan
                    @can('trashed bus management')
                    <li><a class="slide-item" href="{{ url('/' . $page='all_trashed_bus') }}">أرشيف الباصات</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            @can('paths')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-map-alt' style="color: #e74a3b; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة المسارات</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('path management')
                    <li><a class="slide-item" href="{{ url('/' . $page='path') }}">المسارات</a></li>
                    @endcan
                    @can('trashed path management')
                    <li><a class="slide-item" href="{{ url('/' . $page='all_trashed_path') }}">أرشيف المسارات</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            @can('stations')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-building-house' style="color: #858796; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة المحطات</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('station management')
                    <li><a class="slide-item" href="{{ url('/' . $page='station') }}">المحطات</a></li>
                    @endcan
                    @can('trashed station management')
                    <li><a class="slide-item" href="{{ url('/' . $page='all_trashed_station') }}">أرشيف المحطات</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            @can('trips')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-map' style="color: #5a5c69; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة الرحلات</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('trip management')
                    <li><a class="slide-item" href="{{ url('/' . $page='trip') }}">الرحلات</a></li>
                    @endcan
                    @can('trashed trip management')
                    <li><a class="slide-item" href="{{ url('/' . $page='all_trashed_trip') }}">أرشيف الرحلات</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            @if(Auth::user()->hasRole('Admin') && Auth::user()->can('update student status transport'))
            <li class="slide">
                <a class="side-menu__item" href="{{ route('student-transfers.index') }}">
                    <i class='bx bx-transfer-alt' style="color: #2563eb; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">نقل الطلاب</span>
                </a>
            </li>
            @endif

            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-file' style="color: #1a56a7; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة طلبات نقل الطلاب</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    <li><a class="slide-item" href="{{ url('/' . $page='transport') }}">طلبات النقل</a></li>
                </ul>
            </li>

            @can('checkouts')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-check-circle' style="color: #00a65a; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة التفقد</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('checkout management')
                    <li><a class="slide-item" href="{{ url('/' . $page='checkout') }}">التفقد اليومي</a></li>
                    <li><a class="slide-item" href="{{ url('/' . $page='custom-attendance') }}">تفقد مخصص</a></li>
                    @endcan
                </ul>
            </li>
            @endcan

            @can('users')
            <li class="slide">
                <a class="side-menu__item" data-toggle="slide" href="{{ url('/' . $page='#') }}">
                    <i class='bx bxs-group' style="color: #6f42c1; font-size: 1.5rem; margin-left: 10px;"></i>
                    <span class="side-menu__label">إدارة المستخدمين</span><i class="angle fe fe-chevron-down"></i></a>
                <ul class="slide-menu">
                    @can('user management')
                    <li><a class="slide-item" href="{{ url('/' . $page='users') }}">المستخدمين</a></li>
                    @endcan
                    <li><a class="slide-item" href="{{ url('/' . $page='all_trushed_user') }}">أرشيف المستخدمين</a></li>
                    @can('role management')
                    <li><a class="slide-item" href="{{ url('/' . $page='roles') }}">إدارة الأدوار و الصلاحيات</a></li>
                    @endcan
                </ul>
            </li>
            @endcan
        </ul>
    </div>
</aside>
<!-- main-sidebar -->
