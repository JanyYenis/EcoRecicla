<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Administrador - EcoRecicla</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('build/img/logo_mini.png') }}">

    <style>
        :root {
            --primary-green: #28a745;
            --secondary-green: #20c997;
            --light-green: #d4edda;
            --dark-green: #155724;
            --accent-green: #40e0d0;
            --light-bg: #f8f9fa;
            --white: #ffffff;
            --gray-100: #f8f9fa;
            --gray-200: #e9ecef;
            --gray-300: #dee2e6;
            --gray-600: #6c757d;
            --gray-800: #343a40;
            --blue: #007bff;
            --red: #dc3545;
            --yellow: #ffc107;
            --orange: #fd7e14;
            --purple: #6f42c1;
            --sidebar-bg: #ffffff;
            --card-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --card-shadow-hover: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            overflow-x: hidden;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Dashboard Cards */
        .dashboard-card {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border: none;
            overflow: hidden;
        }

        .dashboard-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }

        .card-icon.clients { background: linear-gradient(135deg, #007bff, #0056b3); }
        .card-icon.collectors { background: linear-gradient(135deg, var(--primary-green), var(--dark-green)); }
        .card-icon.materials { background: linear-gradient(135deg, #ffc107, #e0a800); }
        .card-icon.routes { background: linear-gradient(135deg, #dc3545, #c82333); }

        .card-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
        }

        .card-label {
            color: #6c757d;
            font-weight: 500;
            margin-top: 0.5rem;
        }

        .card-change {
            font-size: 0.875rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .card-change.positive {
            color: var(--primary-green);
        }

        .card-change.negative {
            color: #dc3545;
        }

        /* Chart Area */
        .chart-container {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .chart-placeholder {
            height: 300px;
            background: linear-gradient(135deg, var(--light-green), rgba(40, 167, 69, 0.1));
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-green);
            font-size: 1.2rem;
            font-weight: 600;
            border: 2px dashed var(--primary-green);
        }

        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .table-header {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            padding: 1.5rem;
            margin: 0;
            font-weight: 600;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #e9ecef;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(40, 167, 69, 0.05);
        }

        .status-badge {
            padding: 0.375rem 0.75rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-completed {
            background-color: var(--light-green);
            color: var(--dark-green);
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-in-progress {
            background-color: #cce5ff;
            color: #004085;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }

            .card-value {
                font-size: 2rem;
            }
        }

        /* Welcome Section */
        .welcome-section {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
            margin-top: 4rem;
        }

        .welcome-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .welcome-subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        /* Action Buttons */
        .action-btn {
            background: white;
            color: var(--primary-green);
            border: 2px solid var(--primary-green);
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: var(--primary-green);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(40, 167, 69, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary-green);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>

    <style>
        /* Navbar Styles */
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 2rem;
            color: var(--light-green);
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light-green);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-green);
            font-weight: 600;
        }

        /* Sidebar Styles */
        .sidebar {
            background: var(--sidebar-bg);
            min-height: calc(100vh - 76px);
            box-shadow: 2px 0 4px rgba(0,0,0,0.1);
            padding: 1.5rem 0;
            position: fixed;
            top: 76px;
            left: 0;
            width: 280px;
            z-index: 1000;
            transition: transform 0.3s ease;

            overflow-y: auto; /* Scroll vertical automático */
            height: 90vh; /* Altura completa de la ventana */
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: #6c757d;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 0;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--light-green), rgba(40, 167, 69, 0.1));
            color: var(--dark-green);
            border-right: 4px solid var(--primary-green);
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .user-info span {
                display: none;
            }
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            padding: 0.5rem;
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.show {
            display: block;
        }
    </style>

    <style>
        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            margin: 0 2px;
        }

        .btn-edit {
            background: rgba(0, 123, 255, 0.1);
            color: var(--blue);
        }

        .btn-edit:hover {
            background: var(--blue);
            color: white;
            transform: scale(1.1);
        }

        .btn-delete {
            background: rgba(220, 53, 69, 0.1);
            color: var(--red);
        }

        .btn-delete:hover {
            background: var(--red);
            color: white;
            transform: scale(1.1);
        }

        .btn-view {
            background: rgba(40, 167, 69, 0.1);
            color: var(--primary-green);
        }

        .btn-view:hover {
            background: var(--primary-green);
            color: white;
            transform: scale(1.1);
        }

        /* Card Styles */
        .main-card {
            background: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .main-card:hover {
            box-shadow: var(--card-shadow-hover);
        }

        .card-header-custom {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 1.5rem;
        }

        .card-title {
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Table Styles */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--gray-100);
            border: none;
            font-weight: 600;
            color: var(--gray-600);
            padding: 1rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table tbody td {
            border: none;
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-200);
        }

        .table tbody tr:hover {
            background-color: rgba(40, 167, 69, 0.05);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Search and Filter */
        .search-container {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--card-shadow);
        }

        .search-input {
            border: 2px solid var(--gray-300);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: var(--card-shadow-hover);
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1.5rem;
        }

        .modal-header.edit-header {
            background: linear-gradient(135deg, var(--blue), #0056b3);
        }

        .modal-header.delete-header {
            background: linear-gradient(135deg, var(--red), #c82333);
        }

        .modal-title {
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--gray-200);
        }

        /* Form Styles */
        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 2px solid var(--gray-300);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        /* Button Variants */
        .btn-save {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
            transform: translateY(-1px);
        }

        .btn-update {
            background: linear-gradient(135deg, var(--blue), #0056b3);
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
            color: white;
            transform: translateY(-1px);
        }

        .btn-confirm-delete {
            background: linear-gradient(135deg, var(--red), #c82333);
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-confirm-delete:hover {
            background: linear-gradient(135deg, #c82333, #a71e2a);
            color: white;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: var(--gray-200);
            border: none;
            color: var(--gray-600);
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: var(--gray-300);
            color: var(--gray-800);
        }

        /* Stats Cards */
        .stats-card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-green);
            margin: 0;
        }

        .stats-label {
            color: var(--gray-600);
            font-weight: 500;
            margin-top: 0.5rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--gray-600);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            color: var(--primary-green);
        }

        /* Loading */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(40, 167, 69, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary-green);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem;
                text-align: center;
            }

            .page-title {
                font-size: 2rem;
                justify-content: center;
            }

            .btn-add-client {
                width: 100%;
                justify-content: center;
                margin-top: 1rem;
            }

            .table-responsive {
                font-size: 0.875rem;
            }

            .btn-action {
                width: 30px;
                height: 30px;
            }
        }

        /* Pagination */
        .pagination {
            margin: 0;
        }

        .page-link {
            border: none;
            color: var(--primary-green);
            font-weight: 500;
            padding: 0.75rem 1rem;
            margin: 0 2px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background-color: var(--primary-green);
            color: white;
        }

        .page-item.active .page-link {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1));
            color: var(--dark-green);
            border-left: 4px solid var(--primary-green);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(200, 35, 51, 0.1));
            color: #721c24;
            border-left: 4px solid var(--red);
        }

        /* Status Badges */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-active {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--dark-green);
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .status-inactive {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

        /* Vehicle Type Badges */
        .vehicle-type-badge {
            background: rgba(0, 123, 255, 0.1);
            color: var(--blue);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(0, 123, 255, 0.2);
        }

        .type-camion { background: rgba(40, 167, 69, 0.1); color: var(--dark-green); border-color: rgba(40, 167, 69, 0.2); }
        .type-furgoneta { background: rgba(0, 123, 255, 0.1); color: var(--blue); border-color: rgba(0, 123, 255, 0.2); }
        .type-moto { background: rgba(255, 193, 7, 0.1); color: #856404; border-color: rgba(255, 193, 7, 0.2); }
        .type-triciclo { background: rgba(253, 126, 20, 0.1); color: #8a4a00; border-color: rgba(253, 126, 20, 0.2); }

        /* Collector Badge */
        .collector-badge {
            background: rgba(32, 201, 151, 0.1);
            color: #0d6e5d;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(32, 201, 151, 0.2);
        }

        .no-collector {
            background: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

        .form-label i {
            color: var(--primary-green);
        }

        .form-control {
            border: 2px solid var(--gray-300);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .form-control:valid {
            border-color: var(--primary-green);
        }

        .form-control:invalid {
            border-color: var(--red);
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/styles.css'])

    @section('css')
    @show
</head>
<body>
    @component('layouts.componentes.navbar')
    @endcomponent

    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @component('layouts.componentes.sider')
    @endcomponent

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        @yield('contenido')
    </div>

    @section('modal')
    @show

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    @section('js')
    @show

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
