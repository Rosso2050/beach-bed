<!DOCTYPE html>
<html lang="en" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{url('system')}}/assets/images/favicon.png">
    <title>@yield('title')</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- This page CSS -->
    <!-- chartist CSS -->
    <link href="{{url('system')}}/assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <!--Toaster Popup message CSS -->
    <link href="{{url('system')}}/assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{url('system')}}/dist/css/style.min.css" rel="stylesheet">
    <!-- Dashboard 1 Page CSS -->
    <link href="{{url('system')}}/dist/css/pages/dashboard1.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" rel="stylesheet" />

    <!-- Enhanced Modern Styling -->
    <style>
        :root {
            --primary-color: #667eea;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --dark-color: #343a40;
            --shadow-soft: 0 8px 25px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.15);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Enhanced Cards */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }

        .card-header {
            background: var(--primary-color);
            color: white;
            border: none;
            font-weight: 700;
            padding: 1.25rem 1.5rem;
        }

        /* Enhanced Buttons */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            transition: var(--transition);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: var(--primary-color);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: #5a6fd8;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-success {
            background: var(--success-color);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            background: #218838;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }

        .btn-danger {
            background: var(--danger-color);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            background: #c82333;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        }

        .btn-warning {
            background: var(--warning-color);
            color: #212529;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            background: #e0a800;
            box-shadow: 0 8px 25px rgba(255, 193, 7, 0.3);
        }

        .btn-info {
            background: var(--info-color);
        }

        .btn-info:hover {
            transform: translateY(-2px);
            background: #138496;
            box-shadow: 0 8px 25px rgba(23, 162, 184, 0.3);
        }

        /* Enhanced Form Controls */
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: var(--transition);
            background: #fff;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
            transform: translateY(-1px);
        }

        /* Enhanced Tables */
        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-soft);
        }

        .table thead th {
            background: var(--primary-color);
            color: white;
            border: none;
            font-weight: 700;
            padding: 1rem;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
        }

        /* Enhanced Badges */
        .badge {
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            font-size: 0.85rem;
        }

        /* Enhanced Alerts */
        .alert {
            border: none;
            border-radius: var(--border-radius);
            padding: 1.25rem 1.5rem;
            box-shadow: var(--shadow-soft);
        }

        .alert-primary {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        /* Enhanced Navigation */
        .navbar {
            box-shadow: var(--shadow-soft);
            backdrop-filter: blur(10px);
        }

        /* Enhanced Small Boxes */
        .small-box {
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            overflow: hidden;
            position: relative;
        }

        .small-box:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }

        .small-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s;
            opacity: 0;
        }

        .small-box:hover::before {
            animation: shine 0.6s ease-in-out;
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%) translateY(-100%) rotate(45deg);
                opacity: 0;
            }
            50% {
                opacity: 1;
            }
            100% {
                transform: translateX(100%) translateY(100%) rotate(45deg);
                opacity: 0;
            }
        }

        /* Enhanced Sidebar */
        .sidebar {
            box-shadow: var(--shadow-soft);
        }

        /* Smooth Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-gradient);
        }

        /* Loading Animation */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                left: -100%;
            }
            100% {
                left: 100%;
            }
        }

        /* Responsive Enhancements */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1rem;
            }

            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .small-box:hover {
                transform: none;
            }
        }
    </style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body class="skin-default fixed-layout rtl">
<!-- ============================================================== -->
<!-- Preloader - style you can find in spinners.css -->
<!-- ============================================================== -->
<div class="preloader">
    <div class="loader">
        <div class="loader__figure"></div>
        <p class="loader__label"><?= date('Y') ?> DLMA-SHARQ LLC.</p>
    </div>
</div>
<!-- ============================================================== -->
<!-- Main wrapper - style you can find in pages.scss -->
<!-- ============================================================== -->
<div id="main-wrapper">
    <!-- ============================================================== -->
    <!-- Topbar header - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <header class="topbar">
        <nav class="navbar top-navbar navbar-expand-md navbar-dark">
            <!-- ============================================================== -->
            <!-- Logo -->
            <!-- ============================================================== -->
            <div class="navbar-header">
                <a class="navbar-brand" href="index.html">
                    <!-- Logo icon --><b>
                        <!--You can put here icon as well // <i class="wi wi-sunset"></i> //-->
                        <!-- Dark Logo icon -->
                        <img src="{{url('system')}}/assets/images/logo-icon.png" alt="homepage" class="dark-logo" />
                        <!-- Light Logo icon -->
                        <img src="{{url('system')}}/assets/images/logo-light-icon.png" alt="homepage" class="light-logo" />
                    </b>
                    <!--End Logo icon -->
                    <!-- Logo text --><span>
                         <!-- dark Logo text -->
                         <img src="{{url('system')}}/assets/images/logo-text.png" alt="homepage" class="dark-logo" />
                        <!-- Light Logo text -->
                         <img src="{{url('system')}}/assets/images/logo-light-text.png" class="light-logo" alt="homepage" /></span> </a>
            </div>
            <!-- ============================================================== -->
            <!-- End Logo -->
            <!-- ============================================================== -->
            <div class="navbar-collapse">
                <!-- ============================================================== -->
                <!-- toggle and nav items -->
                <!-- ============================================================== -->
                <ul class="navbar-nav ms-auto">
                    <!-- This is  -->
                    <li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                    <li class="nav-item"> <a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)"><i class="icon-menu"></i></a> </li>
                    <!-- ============================================================== -->
                    <!-- Search -->
                    <!-- ============================================================== -->
                    <li class="nav-item">
                        <form class="app-search d-none d-md-block d-lg-block">
                            <input type="text" class="form-control" placeholder="Search & enter">
                        </form>
                    </li>
                </ul>
                <!-- ============================================================== -->
                <!-- User profile and search -->
                <!-- ============================================================== -->
                <ul class="navbar-nav my-lg-0">
                    <!-- ============================================================== -->
                    <!-- Comment -->
                    <!-- ============================================================== -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-email"></i>
                            @php
                                $unreadCount = Auth::user()->unreadNotifications()->count();
                            @endphp
                            @if($unreadCount > 0)
                                <div class="notify"> <span class="heartbit"></span> <span class="point"></span> </div>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end mailbox animated bounceInDown">
                            <ul>
                                <li>
                                    <div class="drop-title">الإشعارات</div>
                                </li>
                                <li>
                                    <div class="message-center">
                                        @php
                                            $notifications = Auth::user()->notifications()->limit(5)->get();
                                        @endphp
                                        @forelse($notifications as $notification)
                                            <a href="javascript:void(0)" onclick="markAsRead('{{ $notification->id }}')">
                                                <div class="btn btn-{{ $notification->data['type'] ?? 'primary' }} btn-circle text-white">
                                                    <i class="{{ $notification->data['icon'] ?? 'ti-bell' }}"></i>
                                                </div>
                                                <div class="mail-contnet">
                                                    <h5>{{ $notification->data['title'] ?? 'إشعار جديد' }}</h5>
                                                    <span class="mail-desc">{{ $notification->data['message'] ?? $notification->data['body'] ?? 'رسالة الإشعار' }}</span>
                                                    <span class="time">{{ $notification->created_at->diffForHumans() }}</span>
                                                </div>
                                                @if($notification->read_at === null)
                                                    <span class="badge badge-danger">جديد</span>
                                                @endif
                                            </a>
                                        @empty
                                            <div class="text-center text-muted p-3">
                                                <i class="ti-bell-off fa-2x mb-2"></i>
                                                <p>لا توجد إشعارات جديدة</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </li>
                                <li>
                                    <a class="nav-link text-center link" href="{{ route('notifications.index') }}"> <strong>عرض جميع الإشعارات</strong> <i class="fa fa-angle-right"></i> </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- ============================================================== -->
                    <!-- End Comment -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- Doctor Waiting Sessions -->
                    <!-- ============================================================== -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" id="2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="ti-user-follow"></i>
                            @php
                                $waitingSessions = \App\Models\Session::where('status', 'confirmed')
                                    ->whereDate('session_date', today())
                                    ->with(['patient', 'doctor', 'service'])
                                    ->orderBy('session_date')
                                    ->take(5)
                                    ->get();
                            @endphp
                            @if($waitingSessions->count() > 0)
                                <div class="notify"> <span class="heartbit"></span> <span class="point"></span> </div>
                            @endif
                        </a>
                        <div class="dropdown-menu mailbox dropdown-menu-end animated bounceInDown" aria-labelledby="2">
                            <ul>
                                <li>
                                    <div class="drop-title">جلسات الانتظار اليوم ({{ $waitingSessions->count() }})</div>
                                </li>
                                <li>
                                    <div class="message-center">
                                        @forelse($waitingSessions as $session)
                                            <a href="{{ route('sessions.show', $session->id) }}">
                                                <div class="user-img">
                                                    <i class="ti-calendar text-primary fa-2x"></i>
                                                    <span class="profile-status {{ $session->status === 'confirmed' ? 'online' : 'busy' }} pull-right"></span>
                                                </div>
                                                <div class="mail-contnet">
                                                    <h5>{{ $session->patient->name }}</h5>
                                                    <span class="mail-desc">د. {{ $session->doctor->name }} - {{ $session->service->name }}</span>
                                                    <span class="time">{{ $session->session_date->format('H:i') }}</span>
                                                </div>
                                            </a>
                                        @empty
                                            <div class="text-center text-muted p-3">
                                                <i class="ti-calendar fa-2x mb-2"></i>
                                                <p>لا توجد جلسات انتظار اليوم</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </li>
                                <li>
                                    <a class="nav-link text-center link" href="{{ route('sessions.index', ['status' => 'confirmed']) }}"> <strong>عرض جميع جلسات الانتظار</strong> <i class="fa fa-angle-right"></i> </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- ============================================================== -->
                    <!-- End Messages -->
                    <!-- ============================================================== -->

                </ul>
            </div>
        </nav>
    </header>
    <!-- ============================================================== -->
    <!-- End Topbar header -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Left Sidebar - style you can find in sidebar.scss  -->
    <!-- ============================================================== -->
    <aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div class="scroll-sidebar">
            <!-- User Profile-->
            <div class="user-profile">
                <div class="user-pro-body">
                    <div><img src="{{url('system')}}/assets/images/users/2.jpg" alt="user-img" class="img-circle"></div>
                    <div class="dropdown">
                        <a href="javascript:void(0)" class="dropdown-toggle u-dropdown link hide-menu" data-bs-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">{{ Auth::user()->name }} <span class="caret"></span></a>
                        <div class="dropdown-menu animated flipInY">
                            <!-- text-->
                            <a href="{{ route('profile.show') }}" class="dropdown-item"><i class="ti-user"></i> الملف الشخصي</a>
                            <!-- text-->
                            <a href="{{ route('balance.show') }}" class="dropdown-item"><i class="ti-wallet"></i> الرصيد</a>
                            <!-- text-->
                            <a href="{{ route('notifications.index') }}" class="dropdown-item"><i class="ti-email"></i> الإشعارات</a>
                            <!-- text-->
                            <div class="dropdown-divider"></div>
                            <!-- text-->
                            <a href="{{ route('settings.account') }}" class="dropdown-item"><i class="ti-settings"></i> إعدادات الحساب</a>
                            <!-- text-->
                            <div class="dropdown-divider"></div>
                            <!-- text-->
                            <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fa fa-power-off"></i> تسجيل الخروج</a>
                            <!-- text-->
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sidebar navigation-->
            <nav class="sidebar-nav">
                <ul id="sidebarnav">

                    <li> <a class="waves-effect waves-dark" href="{{ route('dashboard') }}" aria-expanded="false"><i class="icon-speedometer"></i><span class="hide-menu">لوحة التحكم</span></a></li>


                    <li> <a class="waves-effect waves-dark" href="{{ route('patients.index') }}" aria-expanded="false"><i class="ti-user"></i><span class="hide-menu">المرضى</span></a></li>
                    <li> <a class="waves-effect waves-dark" href="{{ route('sessions.index') }}" aria-expanded="false"><i class="ti-calendar"></i><span class="hide-menu">الجلسات</span></a></li>
                    <li> <a class="waves-effect waves-dark" href="{{ route('transactions.index') }}" aria-expanded="false"><i class="ti-receipt"></i><span class="hide-menu">المعاملات المالية</span></a></li>

                    @canany(['manage users', 'manage roles', 'manage permissions'])
                    <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-user"></i><span class="hide-menu">إدارة المستخدمين</span></a>
                        <ul aria-expanded="false" class="collapse">
                            @can('manage users')
                            <li><a href="{{ route('users.index') }}">المستخدمين</a></li>
                            @endcan
                            @can('manage roles')
                            <li><a href="{{ route('roles.index') }}">الأدوار</a></li>
                            @endcan
                            @can('manage permissions')
                            <li><a href="{{ route('user-management.permissions.index') }}">الصلاحيات</a></li>
                            @endcan
                        </ul>
                    </li>
                    @endcanany

                    <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="ti-settings"></i><span class="hide-menu">الإعدادات</span></a>
                        <ul aria-expanded="false" class="collapse">
                            <li><a href="{{ route('payment-ways.index') }}">طرق الدفع</a></li>
                            <li><a href="{{ route('services.index') }}">الخدمات</a></li>
                            <li><a href="{{ route('service-types.index') }}">أنواع الخدمات</a></li>
                            <li><a href="{{ route('expense-types.index') }}">أنواع المصروفات</a></li>
                            <li><a href="{{ route('packages.index') }}">الباقات</a></li>
                            <li><a href="{{ route('referral-doctors.index') }}">الأطباء المحولين</a></li>
                            <li><a href="{{ route('allergies.index') }}">الحساسية</a></li>
                            <li><a href="{{ route('surgeries.index') }}">العمليات الجراحية</a></li>
                            <li><a href="{{ route('chronic-diseases.index') }}">الأمراض المزمنة</a></li>
                        </ul>
                    </li>

                    <li> <a class="waves-effect waves-dark" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" aria-expanded="false"><i class="fa fa-power-off"></i><span class="hide-menu">تسجيل الخروج</span></a></li>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </ul>
            </nav>
            <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
    </aside>
    <!-- ============================================================== -->
    <!-- End Left Sidebar - style you can find in sidebar.scss  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Page wrapper  -->
    <!-- ============================================================== -->
    <div class="page-wrapper">
        @yield('content')
    </div>
    <!-- ============================================================== -->
    <!-- End Page wrapper  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- footer -->
    <!-- ============================================================== -->
    <footer class="footer">
        © <?= date('Y') ?> Beach Bed LLC.
        <a href="https://www.info-eg.com/">InfoEg</a>
    </footer>
    <!-- ============================================================== -->
    <!-- End footer -->
    <!-- ============================================================== -->
</div>
<!-- ============================================================== -->
<!-- End Wrapper -->
<!-- ============================================================== -->
<!-- ============================================================== -->
<!-- All Jquery -->
<!-- ============================================================== -->
<script src="{{url('system')}}/assets/node_modules/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 5.3 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<!-- slimscrollbar scrollbar JavaScript -->
<script src="{{url('system')}}/dist/js/perfect-scrollbar.jquery.min.js"></script>
<!--Wave Effects -->
<script src="{{url('system')}}/dist/js/waves.js"></script>
<!--Menu sidebar -->
<script src="{{url('system')}}/dist/js/sidebarmenu.js"></script>
<!--Custom JavaScript -->
<script src="{{url('system')}}/dist/js/custom.min.js"></script>
<!-- ============================================================== -->
<!-- This page plugins -->
<!-- ============================================================== -->
<!--morris JavaScript -->
<script src="{{url('system')}}/assets/node_modules/raphael/raphael-min.js"></script>
<script src="{{url('system')}}/assets/node_modules/morrisjs/morris.min.js"></script>
<script src="{{url('system')}}/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js"></script>
<!-- Popup message jquery -->
<script src="{{url('system')}}/assets/node_modules/toast-master/js/jquery.toast.js"></script>
<!-- Chart JS -->
<script src="{{url('system')}}/dist/js/dashboard1.js"></script>
    <script src="{{url('system')}}/assets/node_modules/toast-master/js/jquery.toast.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Enhanced Modern JavaScript -->
<script>
$(document).ready(function() {
    // Enhanced loading animations
    $('.card, .small-box, .btn').each(function(index) {
        $(this).css({
            'animation-delay': (index * 0.1) + 's',
            'animation': 'fadeInUp 0.6s ease-out forwards'
        });
    });

    // Add loading class to buttons on click
    $('.btn').on('click', function() {
        if (!$(this).hasClass('no-loading')) {
            $(this).addClass('loading');
            setTimeout(() => {
                $(this).removeClass('loading');
            }, 2000);
        }
    });

    // Enhanced form validation feedback
    $('.form-control, .form-select').on('blur', function() {
        if ($(this).val() && $(this)[0].checkValidity()) {
            $(this).addClass('is-valid').removeClass('is-invalid');
        } else if (!$(this)[0].checkValidity()) {
            $(this).addClass('is-invalid').removeClass('is-valid');
        }
    });

    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $($(this).attr('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 800, 'easeInOutCubic');
        }
    });

    // Enhanced tooltips
    $('[data-bs-toggle="tooltip"]').tooltip({
        animation: true,
        delay: { show: 300, hide: 100 }
    });

    // Auto-hide alerts after 5 seconds
    $('.alert').each(function() {
        const alert = $(this);
        setTimeout(() => {
            alert.fadeOut(500);
        }, 5000);
    });

    // Initialize Select2 for all select elements
    $('select').each(function() {
        if (!$(this).hasClass('no-select2')) {
            $(this).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $(this).attr('placeholder') || 'اختر...',
                allowClear: true,
                language: {
                    noResults: function() {
                        return 'لا توجد نتائج';
                    },
                    searching: function() {
                        return 'جاري البحث...';
                    }
                }
            });
        }
    });

    // Reinitialize Select2 when new content is loaded dynamically
    $(document).on('DOMNodeInserted', function(e) {
        if ($(e.target).find('select').length > 0) {
            $(e.target).find('select').each(function() {
                if (!$(this).hasClass('no-select2') && !$(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        placeholder: $(this).attr('placeholder') || 'اختر...',
                        allowClear: true
                    });
                }
            });
        }
    });

    // Add ripple effect to buttons
    $('.btn').on('click', function(e) {
        const button = $(this);
        const ripple = $('<span class="ripple"></span>');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        ripple.css({
            width: size,
            height: size,
            left: x,
            top: y
        }).appendTo(button);

        setTimeout(() => ripple.remove(), 600);
    });

    // Enhanced table row hover effects
    $('.table tbody tr').hover(
        function() {
            $(this).find('td').addClass('table-hover-effect');
        },
        function() {
            $(this).find('td').removeClass('table-hover-effect');
        }
    );

    // Parallax effect for cards
    $(window).on('scroll', function() {
        const scrolled = $(this).scrollTop();
        $('.card').each(function() {
            const rate = scrolled * -0.5;
            $(this).css('transform', `translateY(${rate}px)`);
        });
    });

    // Enhanced preloader
    $(window).on('load', function() {
        $('.preloader').fadeOut(800, function() {
            $('body').addClass('loaded');
        });
    });
});

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
    }

    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    .table-hover-effect {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%) !important;
        transition: all 0.3s ease;
    }

    .is-valid {
        border-color: #28a745 !important;
        box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.15) !important;
    }

    .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15) !important;
        }

        /* Select2 Custom Styling */
        .select2-container--bootstrap-5 .select2-selection {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 0.375rem 0.75rem;
            font-family: 'Cairo', sans-serif;
            font-weight: 500;
            transition: var(--transition);
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.15);
        }

        .select2-container--bootstrap-5 .select2-dropdown {
            border: 2px solid var(--primary-color);
            border-radius: 8px;
            box-shadow: var(--shadow-soft);
        }

        .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: var(--primary-color);
            color: white;
        }

        .select2-container--bootstrap-5 .select2-selection__rendered {
            font-family: 'Cairo', sans-serif;
            font-weight: 500;
        }

    body.loaded {
        overflow: visible;
    }

    .preloader {
        transition: opacity 0.8s ease;
    }
`;
document.head.appendChild(style);

// Notification handling functions
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/mark-as-read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the "جديد" badge
            const notificationElement = document.querySelector(`[onclick="markAsRead('${notificationId}')"]`);
            const badge = notificationElement.querySelector('.badge-danger');
            if (badge) {
                badge.remove();
            }

            // Update notification count
            updateNotificationCount();
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateNotificationCount() {
    fetch('/notifications/unread-count')
    .then(response => response.json())
    .then(data => {
        const notifyElement = document.querySelector('.notify');
        if (data.count > 0) {
            if (!notifyElement) {
                const notificationLink = document.querySelector('.nav-link.dropdown-toggle');
                notificationLink.innerHTML += '<div class="notify"> <span class="heartbit"></span> <span class="point"></span> </div>';
            }
        } else {
            if (notifyElement) {
                notifyElement.remove();
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
</body>

</html>
