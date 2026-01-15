<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sleepy Panda Admin</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-bg: #0d1b2a;
            --secondary-bg: #1b263b;
            --card-bg: #1b263b;
            --sidebar-bg: #0d1b2a;
            --accent-color: #4cc9f0;
            --accent-secondary: #7209b7;
            --text-primary: #ffffff;
            --text-secondary: #a8b2d1;
            --border-color: #2d3a4f;
            --success-color: #00d26a;
            --danger-color: #f72585;
            --warning-color: #ffc107;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            padding: 20px 15px;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            padding: 15px 10px;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 20px;
        }

        .sidebar-logo .logo-img {
            width: 65px;
            height: 65px;
            margin-right: 12px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .sidebar-logo .logo-icon {
            display: flex;
            align-items: center;
            margin-right: 12px;
        }

        .sidebar-logo .logo-icon svg {
            width: 40px;
            height: 40px;
        }

        .sidebar-logo .logo-text {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 18px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link:hover, .nav-link.active {
            background: linear-gradient(135deg, rgba(76, 201, 240, 0.15) 0%, rgba(114, 9, 183, 0.15) 100%);
            color: var(--accent-color);
        }

        .nav-link i {
            margin-right: 14px;
            font-size: 20px;
            width: 24px;
            text-align: center;
        }

        .nav-section-title {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--text-secondary);
            margin: 25px 0 12px;
            padding-left: 18px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 25px 30px;
            min-height: 100vh;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 25px;
            background-color: var(--secondary-bg);
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .header-title {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .header-title span {
            color: var(--accent-color);
            font-weight: 600;
        }

        .admin-site-badge {
            background: linear-gradient(135deg, var(--accent-color), var(--accent-secondary));
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 15px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-search {
            position: relative;
        }

        .header-search input {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 10px 15px 10px 40px;
            color: var(--text-primary);
            width: 280px;
            transition: all 0.3s ease;
        }

        .header-search input:focus {
            outline: none;
            border-color: var(--accent-color);
            background-color: rgba(255, 255, 255, 0.08);
        }

        .header-search i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
        }

        .header-icons {
            display: flex;
            gap: 15px;
        }

        .header-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        .header-icon:hover {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 15px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            cursor: pointer;
            border: 1px solid var(--border-color);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent-color), var(--accent-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .user-info {
            text-align: left;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .user-role {
            font-size: 11px;
            color: var(--text-secondary);
        }

        /* Stat Cards */
        .stat-card {
            background-color: var(--card-bg);
            border-radius: 15px;
            padding: 22px;
            border: 1px solid var(--border-color);
            height: 100%;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: var(--accent-color);
            transform: translateY(-3px);
        }

        .stat-card .stat-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-right: 15px;
        }

        .stat-card .stat-icon.blue {
            background: rgba(76, 201, 240, 0.15);
            color: var(--accent-color);
        }

        .stat-card .stat-icon.purple {
            background: rgba(114, 9, 183, 0.15);
            color: var(--accent-secondary);
        }

        .stat-card .stat-icon.green {
            background: rgba(0, 210, 106, 0.15);
            color: var(--success-color);
        }

        .stat-card .stat-icon.pink {
            background: rgba(247, 37, 133, 0.15);
            color: var(--danger-color);
        }

        .stat-card .stat-icon.orange {
            background: rgba(255, 193, 7, 0.15);
            color: var(--warning-color);
        }

        .stat-card .stat-value {
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            color: var(--text-secondary);
            font-size: 13px;
            margin-top: 5px;
        }

        /* Chart Cards */
        .chart-card {
            background-color: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid var(--border-color);
            margin-bottom: 25px;
        }

        .chart-card .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background: transparent;
            border: none;
            padding: 0;
        }

        .chart-card .card-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .chart-filter {
            display: flex;
            gap: 10px;
        }

        .chart-filter-btn {
            padding: 6px 14px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .chart-filter-btn:hover, .chart-filter-btn.active {
            background-color: rgba(76, 201, 240, 0.15);
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        /* Table Styles */
        .table-card {
            background-color: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid var(--border-color);
        }

        .table-card .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background: transparent;
            border: none;
            padding: 0;
        }

        .table {
            color: var(--text-primary);
            margin-bottom: 0;
        }

        .table thead th {
            background-color: rgba(76, 201, 240, 0.08);
            border: none;
            color: var(--text-secondary);
            font-weight: 600;
            padding: 15px 18px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            border-color: var(--border-color);
            padding: 15px 18px;
            vertical-align: middle;
            font-size: 14px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-active {
            background-color: rgba(0, 210, 106, 0.15);
            color: var(--success-color);
        }

        .badge-inactive {
            background-color: rgba(247, 37, 133, 0.15);
            color: var(--danger-color);
        }

        /* Buttons */
        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0 3px;
        }

        .btn-action.btn-view {
            background-color: rgba(76, 201, 240, 0.15);
            color: var(--accent-color);
        }

        .btn-action.btn-edit {
            background-color: rgba(255, 193, 7, 0.15);
            color: var(--warning-color);
        }

        .btn-action.btn-delete {
            background-color: rgba(247, 37, 133, 0.15);
            color: var(--danger-color);
        }

        .btn-action:hover {
            transform: scale(1.1);
        }

        .btn-add {
            background: linear-gradient(135deg, var(--accent-color), var(--accent-secondary));
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 201, 240, 0.3);
            color: white;
        }

        /* Average Sleep Time Section */
        .avg-sleep-section {
            background-color: var(--card-bg);
            border-radius: 15px;
            padding: 20px 25px;
            border: 1px solid var(--border-color);
            margin-top: 20px;
        }

        .avg-sleep-title {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 10px;
        }

        .avg-sleep-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--accent-color);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }

            .sidebar-logo .logo-text,
            .nav-link span,
            .nav-section-title {
                display: none;
            }

            .sidebar-logo {
                justify-content: center;
            }

            .nav-link {
                justify-content: center;
                padding: 14px;
            }

            .nav-link i {
                margin-right: 0;
            }

            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .header-search {
                display: none;
            }
        }

        /* Form Controls for Dark Theme */
        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: var(--accent-color);
            color: var(--text-primary);
            box-shadow: 0 0 0 0.25rem rgba(76, 201, 240, 0.15);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
        }

        /* Modal Styling */
        .modal-content {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 15px;
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
        }

        .btn-close {
            filter: invert(1);
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/LOGO.png') }}" alt="Sleepy Panda" class="logo-img">
            <span class="logo-text">Sleepy Panda</span>
        </div>

        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>User Data</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-title">Jurnal Tidur</div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('journal.daily') }}" class="nav-link {{ request()->routeIs('journal.daily') ? 'active' : '' }}">
                    <i class="bi bi-calendar-day"></i>
                    <span>Daily</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('journal.weekly') }}" class="nav-link {{ request()->routeIs('journal.weekly') ? 'active' : '' }}">
                    <i class="bi bi-calendar-week"></i>
                    <span>Weekly</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('journal.monthly') }}" class="nav-link {{ request()->routeIs('journal.monthly') ? 'active' : '' }}">
                    <i class="bi bi-calendar-month"></i>
                    <span>Monthly</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-title">Account</div>
        <ul class="nav-menu">
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <div class="header-title">
                    Hello, <span>{{ Auth::user()->name ?? 'Admin' }}</span>
                </div>
                <span class="admin-site-badge">Admin Site</span>
            </div>
            <div class="header-right">
                <div class="header-search">
                    <i class="bi bi-search"></i>
                    <input type="text" placeholder="Search...">
                </div>
                <div class="header-icons">
                    <div class="header-icon">
                        <i class="bi bi-bell"></i>
                    </div>
                    <div class="header-icon">
                        <i class="bi bi-gear"></i>
                    </div>
                </div>
                <div class="user-profile dropdown">
                    <div class="d-flex align-items-center" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="user-info ms-2">
                            <div class="user-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                            <div class="user-role">Administrator</div>
                        </div>
                        <i class="bi bi-chevron-down ms-2"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
