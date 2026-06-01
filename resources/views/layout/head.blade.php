<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link rel="stylesheet" href="{{ asset('boot/bootstrap.rtl.min.css') }}">
    <!-- Vazirmatn Font -->
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">

    <link rel="stylesheet" href="{{asset('persian-datepicker.min.css')}}">
    <script src="{{ asset('jquery.min.js') }}"></script>
    <script src="{{ asset('persian-date.min.js') }}"></script>
    <script src="{{ asset('persian-datepicker.min.js') }}"></script>
    <link rel="shortcut icon" href="{{ asset('img/malisan1.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('style/style.css') }}">
    <style>
        :root {
            --main-bg: #e9e7e7;
            --sidebar-bg: #0D6EFD;
            --card-bg: #eaeced;
            --card-border: #fff;
            --border-accent :#0D6EFD;
            --word :#0D6EFD;
            --btn : #2A5097;
            --accent-green: #80b3ff;
            --text-main: #2a5097;
            --text-sidebar : #fff;
            --text-secondary: #002261;
            --icon: #002261;
            --hover:#073883;
            --card-radius: 18px;
            --sidebar-width: 220px;
            --sidebar-width-collapsed: 80px;
            --sidebar-icon-size: 1.2rem;
            --transition: 0.3s cubic-bezier(.4,2,.6,1);
        }
        @font-face {
            font-family: pinar;
            src: url({{asset('fonts/Pinar-DS2-Black.woff2')}});
        }
        @font-face {
            font-family: pinar-md;
            src: url({{asset('fonts/Pinar-DS2-SemiBold.woff2')}});
        }
        @font-face {
            font-family: dana;
            src: url({{asset('fonts/Dana-Black.woff')}});
        }
        body {
            font-family: pinar-md;
            font-size: 0.9rem;
            background: var(--main-bg);
            color: var(--text-main);
        }
        .dataTables_length{
            margin-bottom: 1.5rem;
        }
        table#table thead th,
        table#table tbody td {
            text-align: center;
            vertical-align: middle;
        }
        .paginate_button.current{
            background-color: var(--accent-green) !important;
            border: none !important;
        }
        .sidebar {
            font-family: pinar;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            width: var(--sidebar-width);
            transition: width var(--transition);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            padding-top: 0;
            box-shadow: 0 0 20px 0 #000a;
            overflow-y:auto ;
            overflow-x:hidden ;
        }
        .sidebar::-webkit-scrollbar {
            width: 8px; /* عرض اسکرول‌بار */
        }

        .sidebar::-webkit-scrollbar-track {
          background: rgba(255, 255, 255, 0.1); /* زمینه مسیر اسکرول */
          border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb {
          background: rgba(13, 110, 253, 0.6); /* رنگ آبی تم */
          border-radius: 10px;
          border: 2px solid rgba(0, 238, 255, 0.2); /* حاشیه شیشه‌ای */
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
          background: rgba(13, 110, 253, 0.8); /* رنگ هنگام هاور */
        }

        .sidebar.collapsed {
            width: var(--sidebar-width-collapsed);
        }
        .sidebar .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 20px 12px 12px;
        }
        .sidebar .sidebar-logo {
            color: var(--icon);
            font-size: 2rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            user-select: none;
        }
        .sidebar .sidebar-title {
            color: #002771;
            font-size: 1.3rem;
            font-weight: 700;
            margin-right: 8px;
            transition: opacity var(--transition);
        }
        .sidebar.collapsed .sidebar-title {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }
        .sidebar .sidebar-toggle {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 1.8rem;
            cursor: pointer;
            transition: color 0.2s;
        }
        .sidebar .sidebar-toggle:hover {
            color: var(--accent-green);
        }
        .sidebar .nav {
            width: 100%;
            margin-top: 24px;
        }
        .sidebar .nav-link {
            color: var(--icon);
            display: flex;
            align-items: center;
            height: 48px;
            font-size: var(--sidebar-icon-size);
            border-radius: 12px;
            margin: 8px 0;
            transition: background 0.2s, color 0.2s, padding var(--transition);
            padding-right: 18px;
            gap: 16px;
            white-space: nowrap;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: var(--hover);
            color: var(--accent-green);
        }
        .sidebar .nav-link .menu-label {
            font-size: 1rem;
            font-family: pinar-md;
            color: var(--text-sidebar);
            transition: opacity var(--transition);
        }
        .sidebar.collapsed .nav-link .menu-label {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }
        .sidebar .nav-link .fa {
            margin-left: 0;
        }
        .main-content {
            margin-right: var(--sidebar-width);
            padding: 40px 32px 32px 32px;
            min-height: 100vh;
            background: var(--main-bg);
            transition: margin-right var(--transition);
        }
        .main-content.expanded {
            margin-right: var(--sidebar-width-collapsed);
        }
        .dashboard-header {
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .dashboard-header .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .dashboard-header .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--border-accent);
        }
        .dashboard-header .user-name {
            color: var(--text-main);
            font-weight: 600;
            font-size: 1rem;
            font-family: dana;
        }
        .dashboard-header .dashboard-desc {
            color: var(--text-secondary);
            font-size: 1rem;
        }
        .stat-card {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            padding: 28px 24px 20px 24px;
            margin-bottom: 24px;
            border: 1px solid var(--card-border);
            color: var(--text-main);
        }
        .stat-card .stat-title {
            color: var(--text-secondary);
            font-size: 1.1rem;
            margin-bottom: 8px;
        }
        .stat-card .stat-value {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .stat-card .stat-desc {
            color: var(--accent-green);
            font-size: 1rem;
        }
        .card {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            border: 1px solid var(--card-border);
            color: var(--text-main);
        }
        .card-header {
            background: transparent;
            border-bottom: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: 1.1rem;
        }
        .notification-area {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            border: 1px solid var(--card-border);
            padding: 20px 24px;
            margin-bottom: 24px;
        }
        .notification-area .notif-title {
            color: var(--accent-green);
            font-weight: 700;
            margin-bottom: 12px;
        }
        .notification-area .notif-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }
        .notification-area .notif-icon {
            font-size: 1.3rem;
            color: var(--accent-green);
        }
        .notification-area .notif-text {
            color: var(--text-main);
            font-size: 1rem;
        }
        .chart-card {
            background: var(--card-bg);
            border-radius: var(--card-radius);
            box-shadow: 0 2px 16px 0 #0003;
            border: 1px solid var(--card-border);
            padding: 24px 24px 12px 24px;
            margin-bottom: 24px;
        }
        .chart-placeholder {
            width: 100%;
            height: 180px;
            background: linear-gradient(90deg, #232b39 60%, #181f2a 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 1.2rem;
            font-weight: 500;
        }
        th{
            background-color: var(--sidebar-bg)!important;
        }
        @media (max-width: 991px) {
            .main-content {
                padding: 24px 8px 8px 8px;
            }
        }
        @media (max-width: 767px) {
            th{
                font-size: 0.6rem;
                white-space: nowrap;
            }
            td{
                font-size: 0.6rem;
                white-space: nowrap;
            }
            #btn-show{
                font-size: 0.6rem !important;
                white-space: nowrap;
            }
            .main-content {
                margin-right: 0;
                padding: 16px 4px 16px 4px;
            }
            .sidebar {
                display: none;
            }
            .sidebar.offcanvas-mobile {
                display: none !important;
            }
            .sidebar.offcanvas-mobile.show {
                display: flex !important;
                flex-direction: column;
                position: fixed;
                top: 0;
                right: 0;
                left: 0;
                bottom: 0;
                width: 100vw;
                height: 100vh;
                background: var(--sidebar-bg);
                z-index: 2000;
                box-shadow: 0 0 32px 0 #000a;
                animation: slideInRight 0.3s cubic-bezier(.4,2,.6,1);
            }
            @keyframes slideInRight {
                from { right: -100vw; }
                to { right: 0; }
            }
            .sidebar-header {
                display: flex !important;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding: 24px 20px 12px 12px;
            }
            .sidebar .close-offcanvas {
                display: block;
                background: none;
                border: none;
                color: var(--text-secondary);
                font-size: 2rem;
                cursor: pointer;
            }
            .sidebar .nav {
                flex-direction: column;
                width: 100%;
                margin-top: 32px;
                align-items: flex-start;
            }
            .sidebar .nav-link {
                margin: 0 0 8px 0;
                padding: 0 24px;
                height: 48px;
                flex-direction: row;
                justify-content: flex-start;
                align-items: center;
                font-size: 1.3rem;
                gap: 16px;
            }
            .sidebar .nav-link .menu-label {
                display: block;
                font-size: 1.05rem;
                color: var(--text-sidebar);
                opacity: 1;
                width: auto;
            }
            .dashboard-header {
                flex-direction: row;
                align-items: center;
                text-align: right;
                gap: 8px;
                justify-content: space-between;
            }
            .dashboard-header h2{
                margin-top: 3rem;
                font-size: 1.2rem;
            }
            .dashboard-desc{
                font-size: 0.8rem!important;
            }

            .dashboard-header .user-info {
                flex-direction: row;
                gap: 8px;
            }
            .dashboard-header .user-avatar {
                width: 36px;
                height: 36px;
            }
            .mobile-menu-btn {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                background: var(--card-bg);
                border: 1px solid var(--card-border);
                color: var(--accent-green);
                font-size: 1.3rem;
                padding: 6px 10px;
                border-radius: 12px;
                position: fixed;
                top: 10px;
                right: 10px;
                z-index: 2100;
                box-shadow: 0 2px 8px 0 #0002;
                transition: all 0.2s;
            }
            .mobile-menu-btn:hover {
                background: var(--accent-green);
                color: var(--card-bg);
            }
        }
        @media (min-width: 768px) {
            .mobile-menu-btn {
                display: none !important;
            }

        }
    </style>
    @yield('head')
</head>
