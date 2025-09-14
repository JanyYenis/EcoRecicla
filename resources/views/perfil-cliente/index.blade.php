<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - Cliente | EcoRecicla</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('build/img/logo_mini.png') }}">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-green: #22c55e;
            --secondary-green: #16a34a;
            --light-green: #dcfce7;
            --dark-green: #15803d;
            --accent-green: #34d399;
            --soft-green: #f0fdf4;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --blue: #3b82f6;
            --red: #ef4444;
            --yellow: #f59e0b;
            --orange: #f97316;
            --purple: #8b5cf6;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --card-shadow-hover: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --card-shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--soft-green) 0%, var(--gray-50) 100%);
            color: var(--gray-800);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: var(--white);
            box-shadow: var(--card-shadow);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-green) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--secondary-green) !important;
            transform: scale(1.02);
        }

        .navbar-brand i {
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .btn-logout {
            background: linear-gradient(135deg, var(--red), #dc2626);
            border: none;
            color: white;
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            transform: translateY(-1px);
            box-shadow: var(--card-shadow-hover);
        }

        /* Main Content */
        .main-content {
            padding: 2rem 0;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-subtitle {
            color: var(--gray-600);
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            background: var(--white);
            overflow: hidden;
        }

        .card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            color: white;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-body {
            padding: 2rem;
        }

        /* Profile Section */
        .profile-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-label {
            font-weight: 600;
            color: var(--gray-600);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--gray-900);
            font-weight: 500;
            padding: 0.75rem;
            background: var(--gray-50);
            border-radius: 8px;
            border-left: 4px solid var(--primary-green);
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            border: none;
            color: white;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, var(--secondary-green), var(--primary-green));
            color: white;
            transform: translateY(-1px);
            box-shadow: var(--card-shadow-hover);
        }

        /* Summary Cards */
        .summary-card {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            color: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }

        .summary-card.ekomeritos {
            background: linear-gradient(135deg, var(--yellow), var(--orange));
        }

        .summary-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            display: block;
        }

        .summary-label {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 500;
        }

        .summary-icon {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 2rem;
            opacity: 0.3;
        }

        /* Tables */
        .table-container {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--gray-50);
            border: none;
            font-weight: 600;
            color: var(--gray-700);
            padding: 1.25rem 1rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table tbody td {
            border: none;
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-100);
        }

        .table tbody tr:hover {
            background-color: var(--soft-green);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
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

        .status-pending {
            background-color: rgba(251, 191, 36, 0.1);
            color: #92400e;
            border: 1px solid rgba(251, 191, 36, 0.2);
        }

        .status-in-progress {
            background-color: rgba(59, 130, 246, 0.1);
            color: #1e40af;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .status-completed {
            background-color: rgba(34, 197, 94, 0.1);
            color: #15803d;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        /* Filters */
        .filters-section {
            background: var(--white);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
        }

        .filters-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control, .form-select {
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.25);
        }

        .btn-filter {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-filter:hover {
            background: linear-gradient(135deg, var(--secondary-green), var(--primary-green));
            color: white;
            transform: translateY(-1px);
        }

        .btn-clear {
            background: var(--gray-100);
            border: none;
            color: var(--gray-600);
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-clear:hover {
            background: var(--gray-200);
            color: var(--gray-800);
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 1rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, var(--primary-green), var(--accent-green));
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .timeline-item:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateX(5px);
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2.5rem;
            top: 1.5rem;
            width: 12px;
            height: 12px;
            background: var(--primary-green);
            border-radius: 50%;
            border: 3px solid var(--white);
            box-shadow: var(--card-shadow);
        }

        .timeline-date {
            font-size: 0.875rem;
            color: var(--gray-500);
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .timeline-content {
            color: var(--gray-800);
            font-weight: 500;
            line-height: 1.6;
        }

        .timeline-icon {
            color: var(--primary-green);
            margin-right: 0.5rem;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: var(--card-shadow-lg);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            color: white;
            border: none;
            padding: 2rem;
        }

        .modal-title {
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-close {
            filter: brightness(0) invert(1);
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .btn-close:hover {
            opacity: 1;
            transform: scale(1.1);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border: none;
            background: var(--gray-50);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, var(--secondary-green), var(--primary-green));
            color: white;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: var(--gray-200);
            border: none;
            color: var(--gray-600);
            border-radius: 10px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-cancel:hover {
            background: var(--gray-300);
            color: var(--gray-800);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--gray-500);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            color: var(--primary-green);
        }

        .empty-state h5 {
            color: var(--gray-700);
            margin-bottom: 0.5rem;
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(34, 197, 94, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary-green);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .profile-info {
                grid-template-columns: 1fr;
            }

            .card-body {
                padding: 1.5rem;
            }

            .summary-number {
                font-size: 2rem;
            }

            .table-responsive {
                font-size: 0.875rem;
            }

            .timeline {
                padding-left: 1.5rem;
            }

            .timeline::before {
                left: 0.75rem;
            }

            .timeline-item::before {
                left: -2rem;
            }

            .modal-body {
                padding: 1.5rem;
            }

            .modal-header {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand {
                font-size: 1.5rem;
            }

            .navbar-brand i {
                font-size: 1.75rem;
            }

            .btn-logout {
                padding: 0.4rem 1rem;
                font-size: 0.875rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .summary-card {
                padding: 1.5rem;
            }

            .summary-number {
                font-size: 1.75rem;
            }

            .filters-section {
                padding: 1rem;
            }

            .timeline-item {
                padding: 1rem;
            }
        }

        /* Success Animation */
        .success-checkmark {
            color: var(--primary-green);
            font-size: 1.2rem;
            animation: checkmark 0.5s ease-in-out;
        }

        @keyframes checkmark {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        /* Accessibility */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* High Contrast Mode Support */
        @media (prefers-contrast: high) {
            .card {
                border: 2px solid var(--gray-800);
            }

            .form-control, .form-select {
                border-width: 2px;
            }
        }

        /* Reduced Motion Support */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center w-100">
                <a class="navbar-brand" href="#">
                    <img src="{{ asset('build/img/logo_mini.png') }}" width="12.5%">
                    EcoRecicla
                </a>
                <a type="button" class="btn-logout" href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    Cerrar Sesión
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid main-content">
        <div class="container">
            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="page-title">¡Hola, María González!</h1>
                    <p class="page-subtitle">Bienvenida a tu panel de cliente. Aquí puedes gestionar tus recolecciones y ver tu impacto ambiental.</p>
                </div>
            </div>

            <!-- Profile Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-user-circle"></i>
                            Mi Perfil
                        </div>
                        <div class="card-body">
                            <div class="profile-info" id="profileInfo">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-user"></i>
                                        Nombre Completo
                                    </div>
                                    <div class="info-value" id="displayName">María Elena González Rodríguez</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-id-card"></i>
                                        Documento
                                    </div>
                                    <div class="info-value" id="displayDocument">1.234.567.890</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-envelope"></i>
                                        Email
                                    </div>
                                    <div class="info-value" id="displayEmail">maria.gonzalez@email.com</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-phone"></i>
                                        Teléfono
                                    </div>
                                    <div class="info-value" id="displayPhone">+57 300 123 4567</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Dirección
                                    </div>
                                    <div class="info-value" id="displayAddress">Calle 123 #45-67, Bogotá, Colombia</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn-edit" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                    <i class="fas fa-edit"></i>
                                    Editar Información
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="summary-card">
                        <i class="fas fa-weight summary-icon"></i>
                        <span class="summary-number" id="totalMaterials">1,250</span>
                        <span class="summary-label">kg de Materiales Entregados</span>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="summary-card ekomeritos">
                        <i class="fas fa-coins summary-icon"></i>
                        <span class="summary-number" id="totalEkomeritos">15,750</span>
                        <span class="summary-label">Ekomeritos Acumulados</span>
                    </div>
                </div>
            </div>

            <!-- Scheduled Collections Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-calendar-alt"></i>
                            Recolecciones Programadas
                        </div>
                        <div class="card-body">
                            <!-- Filters -->
                            <div class="filters-section">
                                <h6 class="filters-title">
                                    <i class="fas fa-filter"></i>
                                    Filtros
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="scheduledStartDate" class="form-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Fecha Inicial
                                        </label>
                                        <input type="date" class="form-control" id="scheduledStartDate">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="scheduledEndDate" class="form-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Fecha Final
                                        </label>
                                        <input type="date" class="form-control" id="scheduledEndDate">
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <div class="d-flex gap-2 w-100">
                                            <button type="button" class="btn-filter flex-fill" onclick="filterScheduledCollections()">
                                                <i class="fas fa-search"></i>
                                                Filtrar
                                            </button>
                                            <button type="button" class="btn-clear" onclick="clearScheduledFilters()">
                                                <i class="fas fa-times"></i>
                                                Limpiar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="table-container">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Material</th>
                                                <th>Cantidad</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody id="scheduledTableBody">
                                            <!-- Content will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Empty State -->
                                <div class="empty-state d-none" id="scheduledEmptyState">
                                    <i class="fas fa-calendar-times"></i>
                                    <h5>No hay recolecciones programadas</h5>
                                    <p class="mb-0">No se encontraron recolecciones para el período seleccionado</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivered Materials Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-box-open"></i>
                            Materiales Entregados
                        </div>
                        <div class="card-body">
                            <!-- Filters -->
                            <div class="filters-section">
                                <h6 class="filters-title">
                                    <i class="fas fa-filter"></i>
                                    Filtros
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="deliveredStartDate" class="form-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Fecha Inicial
                                        </label>
                                        <input type="date" class="form-control" id="deliveredStartDate">
                                    </div>
                                    <div class="col-md-4">
                                        <label for="deliveredEndDate" class="form-label">
                                            <i class="fas fa-calendar-alt"></i>
                                            Fecha Final
                                        </label>
                                        <input type="date" class="form-control" id="deliveredEndDate">
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <div class="d-flex gap-2 w-100">
                                            <button type="button" class="btn-filter flex-fill" onclick="filterDeliveredMaterials()">
                                                <i class="fas fa-search"></i>
                                                Filtrar
                                            </button>
                                            <button type="button" class="btn-clear" onclick="clearDeliveredFilters()">
                                                <i class="fas fa-times"></i>
                                                Limpiar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Table -->
                            <div class="table-container">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Material</th>
                                                <th>Cantidad (kg)</th>
                                                <th>Ekomeritos</th>
                                            </tr>
                                        </thead>
                                        <tbody id="deliveredTableBody">
                                            <!-- Content will be loaded here -->
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Empty State -->
                                <div class="empty-state d-none" id="deliveredEmptyState">
                                    <i class="fas fa-box"></i>
                                    <h5>No hay materiales entregados</h5>
                                    <p class="mb-0">No se encontraron entregas para el período seleccionado</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-history"></i>
                            Actividad Reciente
                        </div>
                        <div class="card-body">
                            <div class="timeline" id="activityTimeline">
                                <!-- Timeline items will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">
                        <i class="fas fa-user-edit"></i>
                        Editar Mi Información
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editName" class="form-label">
                                    <i class="fas fa-user"></i>
                                    Nombre Completo
                                </label>
                                <input type="text" class="form-control" id="editName" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese su nombre completo.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editDocument" class="form-label">
                                    <i class="fas fa-id-card"></i>
                                    Documento
                                </label>
                                <input type="text" class="form-control" id="editDocument" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese su documento.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editEmail" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Email
                                </label>
                                <input type="email" class="form-control" id="editEmail" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese un email válido.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editPhone" class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Teléfono
                                </label>
                                <input type="tel" class="form-control" id="editPhone" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese su teléfono.
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="editAddress" class="form-label">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Dirección
                                </label>
                                <textarea class="form-control" id="editAddress" rows="3" required></textarea>
                                <div class="invalid-feedback">
                                    Por favor ingrese su dirección.
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="button" class="btn-save" onclick="saveProfile()">
                        <i class="fas fa-save"></i>
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Global variables
        let scheduledCollections = [];
        let deliveredMaterials = [];
        let activityData = [];
        let filteredScheduled = [];
        let filteredDelivered = [];

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            renderScheduledCollections();
            renderDeliveredMaterials();
            renderActivityTimeline();
            updateSummaryCards();

            // Set default date ranges (last 30 days)
            const today = new Date();
            const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));

            $('#scheduledEndDate, #deliveredEndDate').val(today.toISOString().split('T')[0]);
            $('#scheduledStartDate, #deliveredStartDate').val(thirtyDaysAgo.toISOString().split('T')[0]);
        });

        // Load sample data
        function loadSampleData() {
            // Sample scheduled collections
            scheduledCollections = [
                {
                    id: 1,
                    date: '2024-01-28',
                    material: 'Plástico PET',
                    quantity: '15 kg',
                    status: 'pending'
                },
                {
                    id: 2,
                    date: '2024-01-30',
                    material: 'Cartón Corrugado',
                    quantity: '25 kg',
                    status: 'pending'
                },
                {
                    id: 3,
                    date: '2024-02-02',
                    material: 'Vidrio Transparente',
                    quantity: '10 kg',
                    status: 'in-progress'
                },
                {
                    id: 4,
                    date: '2024-02-05',
                    material: 'Papel Blanco',
                    quantity: '20 kg',
                    status: 'pending'
                }
            ];

            // Sample delivered materials
            deliveredMaterials = [
                {
                    id: 1,
                    date: '2024-01-25',
                    material: 'Plástico PET',
                    quantity: 18,
                    ekomeritos: 180
                },
                {
                    id: 2,
                    date: '2024-01-23',
                    material: 'Cartón Corrugado',
                    quantity: 30,
                    ekomeritos: 150
                },
                {
                    id: 3,
                    date: '2024-01-20',
                    material: 'Chatarra de Hierro',
                    quantity: 45,
                    ekomeritos: 450
                },
                {
                    id: 4,
                    date: '2024-01-18',
                    material: 'Vidrio Transparente',
                    quantity: 12,
                    ekomeritos: 60
                },
                {
                    id: 5,
                    date: '2024-01-15',
                    material: 'Papel Blanco',
                    quantity: 22,
                    ekomeritos: 110
                },
                {
                    id: 6,
                    date: '2024-01-12',
                    material: 'Plástico HDPE',
                    quantity: 16,
                    ekomeritos: 160
                },
                {
                    id: 7,
                    date: '2024-01-10',
                    material: 'Aluminio',
                    quantity: 8,
                    ekomeritos: 120
                },
                {
                    id: 8,
                    date: '2024-01-08',
                    material: 'Cartón Corrugado',
                    quantity: 35,
                    ekomeritos: 175
                }
            ];

            // Sample activity data
            activityData = [
                {
                    id: 1,
                    date: '2024-01-25',
                    type: 'delivery',
                    description: 'Entregaste 18kg de Plástico PET y ganaste 180 ekomeritos',
                    icon: 'fa-box-open'
                },
                {
                    id: 2,
                    date: '2024-01-24',
                    type: 'schedule',
                    description: 'Programaste una recolección de Cartón Corrugado para el 30 de enero',
                    icon: 'fa-calendar-plus'
                },
                {
                    id: 3,
                    date: '2024-01-23',
                    type: 'delivery',
                    description: 'Entregaste 30kg de Cartón Corrugado y ganaste 150 ekomeritos',
                    icon: 'fa-box-open'
                },
                {
                    id: 4,
                    date: '2024-01-22',
                    type: 'profile',
                    description: 'Actualizaste tu información de perfil',
                    icon: 'fa-user-edit'
                },
                {
                    id: 5,
                    date: '2024-01-20',
                    type: 'delivery',
                    description: 'Entregaste 45kg de Chatarra de Hierro y ganaste 450 ekomeritos',
                    icon: 'fa-box-open'
                },
                {
                    id: 6,
                    date: '2024-01-18',
                    type: 'delivery',
                    description: 'Entregaste 12kg de Vidrio Transparente y ganaste 60 ekomeritos',
                    icon: 'fa-box-open'
                }
            ];

            filteredScheduled = [...scheduledCollections];
            filteredDelivered = [...deliveredMaterials];
        }

        // Setup event listeners
        function setupEventListeners() {
            // Modal events
            $('#editProfileModal').on('show.bs.modal', function() {
                loadProfileData();
            });

            // Form validation
            $('#editProfileForm').on('submit', function(e) {
                e.preventDefault();
                saveProfile();
            });

            // Real-time validation
            $('.form-control').on('input blur', function() {
                validateField(this);
            });

            // Filter change events
            $('#scheduledStartDate, #scheduledEndDate').on('change', function() {
                filterScheduledCollections();
            });

            $('#deliveredStartDate, #deliveredEndDate').on('change', function() {
                filterDeliveredMaterials();
            });
        }

        // Load profile data into modal
        function loadProfileData() {
            $('#editName').val($('#displayName').text());
            $('#editDocument').val($('#displayDocument').text());
            $('#editEmail').val($('#displayEmail').text());
            $('#editPhone').val($('#displayPhone').text());
            $('#editAddress').val($('#displayAddress').text());
        }

        // Save profile
        function saveProfile() {
            const form = document.getElementById('editProfileForm');

            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            // Show loading state
            const saveBtn = $('.btn-save');
            const originalText = saveBtn.html();
            saveBtn.prop('disabled', true);
            saveBtn.html('<span class="loading-spinner"></span> Guardando...');

            // Simulate API call
            setTimeout(() => {
                // Update profile display
                $('#displayName').text($('#editName').val());
                $('#displayDocument').text($('#editDocument').val());
                $('#displayEmail').text($('#editEmail').val());
                $('#displayPhone').text($('#editPhone').val());
                $('#displayAddress').text($('#editAddress').val());

                // Add activity
                const newActivity = {
                    id: activityData.length + 1,
                    date: new Date().toISOString().split('T')[0],
                    type: 'profile',
                    description: 'Actualizaste tu información de perfil',
                    icon: 'fa-user-edit'
                };
                activityData.unshift(newActivity);
                renderActivityTimeline();

                // Reset form and close modal
                form.classList.remove('was-validated');
                $('#editProfileModal').modal('hide');

                // Show success message
                Swal.fire({
                    title: '¡Perfil Actualizado!',
                    text: 'Tu información ha sido actualizada exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#22c55e',
                    confirmButtonText: 'Entendido',
                    timer: 3000,
                    timerProgressBar: true
                });

                // Reset button
                saveBtn.prop('disabled', false);
                saveBtn.html(originalText);
            }, 2000);
        }

        // Validate field
        function validateField(field) {
            const $field = $(field);
            const isValid = field.checkValidity();

            if (isValid) {
                $field.removeClass('is-invalid').addClass('is-valid');
            } else {
                $field.removeClass('is-valid').addClass('is-invalid');
            }

            return isValid;
        }

        // Filter scheduled collections
        function filterScheduledCollections() {
            const startDate = $('#scheduledStartDate').val();
            const endDate = $('#scheduledEndDate').val();

            filteredScheduled = scheduledCollections.filter(item => {
                const matchesDate = (!startDate || item.date >= startDate) &&
                                  (!endDate || item.date <= endDate);
                return matchesDate;
            });

            renderScheduledCollections();
            showNotification('Filtros aplicados exitosamente', 'success');
        }

        // Clear scheduled filters
        function clearScheduledFilters() {
            $('#scheduledStartDate, #scheduledEndDate').val('');
            filteredScheduled = [...scheduledCollections];
            renderScheduledCollections();
            showNotification('Filtros limpiados', 'info');
        }

        // Filter delivered materials
        function filterDeliveredMaterials() {
            const startDate = $('#deliveredStartDate').val();
            const endDate = $('#deliveredEndDate').val();

            filteredDelivered = deliveredMaterials.filter(item => {
                const matchesDate = (!startDate || item.date >= startDate) &&
                                  (!endDate || item.date <= endDate);
                return matchesDate;
            });

            renderDeliveredMaterials();
            updateSummaryCards();
            showNotification('Filtros aplicados exitosamente', 'success');
        }

        // Clear delivered filters
        function clearDeliveredFilters() {
            $('#deliveredStartDate, #deliveredEndDate').val('');
            filteredDelivered = [...deliveredMaterials];
            renderDeliveredMaterials();
            updateSummaryCards();
            showNotification('Filtros limpiados', 'info');
        }

        // Render scheduled collections
        function renderScheduledCollections() {
            const tbody = $('#scheduledTableBody');
            const emptyState = $('#scheduledEmptyState');

            if (filteredScheduled.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                return;
            }

            emptyState.addClass('d-none');
            tbody.empty();

            filteredScheduled.forEach(item => {
                const statusClass = getStatusClass(item.status);
                const statusText = getStatusText(item.status);
                const statusIcon = getStatusIcon(item.status);

                const row = `
                    <tr>
                        <td>
                            <strong>${formatDate(item.date)}</strong>
                        </td>
                        <td>
                            <i class="fas fa-recycle me-2 text-success"></i>
                            ${item.material}
                        </td>
                        <td>
                            <strong>${item.quantity}</strong>
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        }

        // Render delivered materials
        function renderDeliveredMaterials() {
            const tbody = $('#deliveredTableBody');
            const emptyState = $('#deliveredEmptyState');

            if (filteredDelivered.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                return;
            }

            emptyState.addClass('d-none');
            tbody.empty();

            filteredDelivered.forEach(item => {
                const row = `
                    <tr>
                        <td>
                            <strong>${formatDate(item.date)}</strong>
                        </td>
                        <td>
                            <i class="fas fa-recycle me-2 text-success"></i>
                            ${item.material}
                        </td>
                        <td>
                            <strong>${item.quantity}</strong>
                        </td>
                        <td>
                            <span class="text-warning fw-bold">
                                <i class="fas fa-coins me-1"></i>
                                ${item.ekomeritos.toLocaleString('es-CO')}
                            </span>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        }

        // Render activity timeline
        function renderActivityTimeline() {
            const timeline = $('#activityTimeline');
            timeline.empty();

            activityData.slice(0, 6).forEach(item => {
                const timelineItem = `
                    <div class="timeline-item">
                        <div class="timeline-date">${formatDate(item.date)}</div>
                        <div class="timeline-content">
                            <i class="fas ${item.icon} timeline-icon"></i>
                            ${item.description}
                        </div>
                    </div>
                `;
                timeline.append(timelineItem);
            });
        }

        // Update summary cards
        function updateSummaryCards() {
            const totalQuantity = filteredDelivered.reduce((sum, item) => sum + item.quantity, 0);
            const totalEkomeritos = filteredDelivered.reduce((sum, item) => sum + item.ekomeritos, 0);

            // Animate counters
            animateCounter('#totalMaterials', totalQuantity);
            animateCounter('#totalEkomeritos', totalEkomeritos);
        }

        // Animate counter
        function animateCounter(element, target) {
            const $element = $(element);
            const duration = 1500;
            const steps = 30;
            const increment = target / steps;
            let current = 0;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }

                $element.text(Math.floor(current).toLocaleString('es-CO'));
            }, duration / steps);
        }

        // Get status class
        function getStatusClass(status) {
            switch(status) {
                case 'pending': return 'status-pending';
                case 'in-progress': return 'status-in-progress';
                case 'completed': return 'status-completed';
                default: return 'status-pending';
            }
        }

        // Get status text
        function getStatusText(status) {
            switch(status) {
                case 'pending': return 'Pendiente';
                case 'in-progress': return 'En Curso';
                case 'completed': return 'Finalizada';
                default: return 'Pendiente';
            }
        }

        // Get status icon
        function getStatusIcon(status) {
            switch(status) {
                case 'pending': return 'fa-clock';
                case 'in-progress': return 'fa-spinner';
                case 'completed': return 'fa-check-circle';
                default: return 'fa-clock';
            }
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        // Show notification
        function showNotification(message, type = 'info') {
            const alertClass = type === 'success' ? 'alert-success' :
                              type === 'error' ? 'alert-danger' : 'alert-info';

            const notification = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed"
                     style="top: 100px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;

            $('body').append(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                $('.alert').fadeOut();
            }, 3000);
        }

        // Logout function
        function logout() {
            Swal.fire({
                title: '¿Cerrar Sesión?',
                text: '¿Estás seguro de que deseas cerrar tu sesión?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, cerrar sesión',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Cerrando sesión...',
                        text: 'Por favor espera',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Simulate logout
                    setTimeout(() => {
                        Swal.fire({
                            title: '¡Hasta pronto!',
                            text: 'Has cerrado sesión exitosamente',
                            icon: 'success',
                            confirmButtonColor: '#22c55e',
                            confirmButtonText: 'Entendido',
                            timer: 2000,
                            timerProgressBar: true
                        }).then(() => {
                            // Redirect to login
                            console.log('Redirecting to login...');
                            // window.location.href = 'login.html';
                        });
                    }, 1500);
                }
            });
        }

        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            // Ctrl/Cmd + E to edit profile
            if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
                e.preventDefault();
                $('#editProfileModal').modal('show');
            }

            // Escape to close modals
            if (e.key === 'Escape') {
                $('.modal').modal('hide');
            }
        });

        // Auto-focus management
        $('#editProfileModal').on('shown.bs.modal', function() {
            $('#editName').focus();
        });

        // Handle window resize
        $(window).on('resize', function() {
            // Adjust table responsiveness if needed
            if ($(window).width() < 768) {
                $('.table-responsive').addClass('small-screen');
            } else {
                $('.table-responsive').removeClass('small-screen');
            }
        });

        // Form reset on page visibility change
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                // Refresh data if needed
                updateSummaryCards();
            }
        });

        // Initialize tooltips if needed
        $(function () {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });

        // Handle online/offline status
        window.addEventListener('online', function() {
            showNotification('Conexión restaurada', 'success');
        });

        window.addEventListener('offline', function() {
            showNotification('Sin conexión a internet', 'error');
        });

        // Auto-refresh data every 5 minutes
        setInterval(() => {
            if (document.visibilityState === 'visible') {
                // In a real app, you would fetch fresh data here
                console.log('Auto-refreshing data...');
            }
        }, 300000); // 5 minutes
    </script>
</body>
</html>
