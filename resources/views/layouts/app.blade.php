<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workshop Training System')</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ========== GLOBAL ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
        }
        
        a { text-decoration: none; }
        
        /* ========== NAVBAR ========== */
        .navbar {
            background-color: #1e293b;
            padding: 15px 0;
            border-bottom: 3px solid #6366f1;
        }
        
        .navbar .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .navbar-brand {
            color: #6366f1;
            font-size: 24px;
            font-weight: bold;
        }
        
        .navbar-brand i { margin-right: 8px; }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav-links li a {
            color: #e2e8f0;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        
        .nav-links li a:hover {
            color: #6366f1;
            background-color: rgba(99, 102, 241, 0.1);
        }
        
        .nav-links li a.active {
            color: #6366f1;
            font-weight: bold;
        }
        
        .nav-links .dropdown { position: relative; }
        .nav-links .dropdown-menu {
            display: none;
            position: absolute;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 8px 0;
            min-width: 150px;
            top: 100%;
            right: 0;
        }
        .nav-links .dropdown:hover .dropdown-menu { display: block; }
        .dropdown-menu li { list-style: none; }
        .dropdown-menu li a {
            display: block;
            padding: 8px 20px;
            color: #e2e8f0;
        }
        .dropdown-menu li a:hover {
            background: #334155;
            color: #6366f1;
        }
        
        /* ========== CONTAINER ========== */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* ========== PAGE WRAPPER ========== */
        .page-wrapper {
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }
        .page-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* ========== PAGE HEADER ========== */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .page-header h1 {
            font-size: 28px;
            color: #e2e8f0;
            margin: 0;
        }
        
        /* ========== DASHBOARD ========== */
        .dashboard-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 70vh;
            padding: 20px 0;
        }
        .dashboard-container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
        }
        .dashboard-header {
            text-align: left;
            margin-bottom: 30px;
            padding-left: 120px;
        }
        .dashboard-header h1 {
            font-size: 32px;
            color: #e2e8f0;
            display: inline-block;
            padding-bottom: 10px;
        }
        .dashboard-container .card {
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* ========== STATS ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
        .stat-card {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 25px 20px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 {
            color: #6366f1;
            font-size: 40px;
            margin-bottom: 5px;
        }
        .stat-card p {
            color: #94a3b8;
            margin-bottom: 0;
        }
        
        /* ========== CARDS ========== */
        .card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #1e293b;
            border-bottom: 1px solid #334155;
            padding: 15px 20px;
            font-weight: bold;
            color: #e2e8f0;
        }
        .card-body { padding: 20px; }
        
        /* ========== BUTTONS ========== */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background-color: #6366f1;
            color: white;
        }
        .btn-primary:hover {
            background-color: #4f46e5;
            transform: translateY(-2px);
        }
        .btn-secondary {
            background-color: #475569;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #64748b;
        }
        .btn-warning {
            background-color: #f59e0b;
            color: #1e293b;
        }
        .btn-warning:hover {
            background-color: #d97706;
        }
        .btn-danger {
            background-color: #dc2626;
            color: white;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
        }
        .btn-info {
            background-color: #06b6d4;
            color: white;
        }
        .btn-info:hover {
            background-color: #0891b2;
        }
        .btn-sm {
            padding: 5px 12px;
            font-size: 12px;
        }
        
        /* ========== TABLES ========== */
        .table-responsive { overflow-x: auto; }
        .table {
            width: 100%;
            border-collapse: collapse;
            color: #e2e8f0;
        }
        .table th {
            background-color: #1e293b;
            border: 1px solid #334155;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
        }
        .table td {
            border: 1px solid #334155;
            padding: 10px 15px;
        }
        .table-striped tbody tr:nth-child(odd) {
            background-color: #1e293b;
        }
        .table-striped tbody tr:nth-child(even) {
            background-color: #0f172a;
        }
        .table tbody tr:hover {
            background-color: #334155;
        }
        
        /* ========== FORMS ========== */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #e2e8f0;
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            background-color: #0f172a;
            border: 1px solid #334155;
            border-radius: 6px;
            color: #e2e8f0;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
        .form-control::placeholder { color: #64748b; }
        .form-control.is-invalid { border-color: #f87171; }
        .invalid-feedback {
            color: #f87171;
            font-size: 13px;
            margin-top: 4px;
        }
        .form-select {
            width: 100%;
            padding: 10px 14px;
            background-color: #0f172a;
            border: 1px solid #334155;
            border-radius: 6px;
            color: #e2e8f0;
            font-size: 15px;
        }
        .form-select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
        
        /* ========== FOOTER ========== */
        .footer {
            background-color: #1e293b;
            color: #94a3b8;
            padding: 20px 0;
            margin-top: 40px;
            border-top: 1px solid #334155;
            text-align: center;
        }
        
        /* ========== SEARCH BOX ========== */
        .search-box {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .search-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }
        .search-field {
            flex: 1;
            min-width: 180px;
        }
        .search-field .form-control,
        .search-field .form-select {
            width: 100%;
        }
        .search-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .search-actions .btn {
            white-space: nowrap;
            padding: 10px 20px;
        }
        
        /* ========== ACTION BUTTONS ========== */
        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .action-buttons .btn {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        /* ========== BADGES ========== */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-pending {
            background-color: #b45309;
            color: #fcd34d;
        }
        .badge-ongoing {
            background-color: #1d4ed8;
            color: #93c5fd;
        }
        .badge-completed {
            background-color: #065f46;
            color: #6ee7b7;
        }
        .badge-active {
            background-color: #065f46;
            color: #6ee7b7;
        }
        .badge-inactive {
            background-color: #7f1d1d;
            color: #fca5a5;
        }
        .badge-paid {
            background-color: #065f46;
            color: #6ee7b7;
        }
        .badge-cancelled {
            background-color: #7f1d1d;
            color: #fca5a5;
        }
        
        /* ========== ALERTS ========== */
        .alert {
            padding: 12px 18px;
            border-radius: 6px;
            margin-bottom: 15px;
            border: 1px solid;
        }
        .alert-success {
            background-color: #065f46;
            border-color: #047857;
            color: #6ee7b7;
        }
        .alert-danger {
            background-color: #7f1d1d;
            border-color: #991b1b;
            color: #fca5a5;
        }
        .btn-close {
            float: right;
            background: none;
            border: none;
            color: inherit;
            font-size: 20px;
            cursor: pointer;
            opacity: 0.7;
        }
        .btn-close:hover { opacity: 1; }
        
        /* ========== PAGINATION ========== */
        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        .pagination-wrapper .pagination {
            display: flex;
            gap: 5px;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .pagination-wrapper .pagination li { display: inline-block; }
        .pagination-wrapper .pagination a,
        .pagination-wrapper .pagination span {
            display: inline-block;
            padding: 8px 14px;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 6px;
            color: #e2e8f0;
            min-width: 36px;
            text-align: center;
        }
        .pagination-wrapper .pagination a:hover {
            background: #6366f1;
            color: white;
        }
        .pagination-wrapper .pagination .active span {
            background: #6366f1;
            color: white;
        }
        .pagination-wrapper .pagination .disabled span {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        /* ========== LOGIN ========== */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            padding: 20px;
        }
        .login-container { width: 100%; max-width: 420px; }
        .login-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 40px 35px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            position: relative;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #818cf8, #6366f1);
            background-size: 200% 100%;
            animation: shimmer 3s ease-in-out infinite;
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header .icon {
            font-size: 48px;
            color: #6366f1;
            display: block;
            margin-bottom: 10px;
        }
        .login-header h1 {
            color: white;
            font-size: 28px;
        }
        .login-header p {
            color: #94a3b8;
            font-size: 14px;
        }
        .login-form .form-group { margin-bottom: 20px; }
        .login-form label {
            color: #e2e8f0;
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }
        .login-form label .required { color: #f87171; }
        .input-with-icon { position: relative; }
        .input-with-icon i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        .input-with-icon .form-control { padding-left: 42px; }
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.35);
        }
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .form-options a {
            color: #94a3b8;
            font-size: 14px;
        }
        .form-options a:hover { color: #6366f1; }
        .register-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #334155;
        }
        .register-link p {
            color: #94a3b8;
            font-size: 14px;
        }
        .register-link a {
            color: #6366f1;
            font-weight: 600;
        }
        .register-link a:hover { text-decoration: underline; }
        
        /* ========== HELPERS ========== */
        .d-flex { display: flex; }
        .justify-between { justify-content: space-between; }
        .align-center { align-items: center; }
        .gap-10 { gap: 10px; }
        .gap-20 { gap: 20px; }
        .mt-20 { margin-top: 20px; }
        .mb-20 { margin-bottom: 20px; }
        .mb-10 { margin-bottom: 10px; }
        .text-center { text-align: center; }
        .text-muted { color: #94a3b8; }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }
        .col { padding: 0 10px; flex: 1; }
        .col-2 { flex: 0 0 16.666%; }
        .col-3 { flex: 0 0 25%; }
        .col-4 { flex: 0 0 33.333%; }
        .col-6 { flex: 0 0 50%; }
        .col-12 { flex: 0 0 100%; }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .navbar .container {
                flex-direction: column;
                gap: 10px;
            }
            .nav-links {
                justify-content: center;
            }
            .row {
                flex-direction: column;
            }
            .col-2, .col-3, .col-4, .col-6 {
                flex: 0 0 100%;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            .login-card {
                padding: 30px 20px;
            }
            .form-options {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            .page-header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }
            .page-header .btn {
                width: 100%;
                text-align: center;
            }
            .search-row {
                flex-direction: column;
            }
            .search-field {
                width: 100%;
                min-width: unset;
            }
            .search-actions {
                width: 100%;
            }
            .search-actions .btn {
                flex: 1;
                text-align: center;
            }
            .dashboard-container .card {
                max-width: 100%;
            }
            .stats-grid {
                max-width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .search-actions {
                flex-direction: column;
            }
            .search-actions .btn {
                width: 100%;
            }
            .nav-links {
                flex-direction: column;
                gap: 5px;
                width: 100%;
            }
            .nav-links li {
                width: 100%;
            }
            .nav-links li a {
                display: block;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- ========== NAVBAR ========== -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-chalkboard-teacher"></i> Workshop Training
            </a>
            <ul class="nav-links">
                @auth
                    <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a></li>
                    <li><a href="{{ route('workshops.index') }}" class="{{ request()->routeIs('workshops.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i> Workshops
                    </a></li>
                    <li><a href="{{ route('participants.index') }}" class="{{ request()->routeIs('participants.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Participants
                    </a></li>
                    <li><a href="{{ route('registrations.index') }}" class="{{ request()->routeIs('registrations.*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list"></i> Registrations
                    </a></li>
                    <li class="dropdown">
                        <a href="#"><i class="fas fa-user-circle"></i> {{ Auth::user()->name }}</a>
                        <ul class="dropdown-menu">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" style="background:none;border:none;color:#e2e8f0;padding:8px 20px;width:100%;text-align:left;cursor:pointer;">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a></li>
                    <li><a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">
                        <i class="fas fa-user-plus"></i> Register
                    </a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <!-- ========== MAIN CONTENT ========== -->
    <main style="padding: 20px 0;">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                    <button class="btn-close" onclick="this.parentElement.style.display='none'">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                    <button class="btn-close" onclick="this.parentElement.style.display='none'">&times;</button>
                </div>
            @endif

            @yield('content')

            <footer class="footer">
                <div class="container">
                    <p>&copy; {{ date('Y') }} Workshop & Training System. All rights reserved.</p>
                </div>
            </footer>
        </div>
    </main>


    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() { alert.style.display = 'none'; }, 500);
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>