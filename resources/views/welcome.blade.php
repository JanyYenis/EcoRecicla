<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoRecicla - Recicla, Gana y Ayuda al Planeta</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
            --gray-900: #212529;
            --blue: #007bff;
            --red: #dc3545;
            --yellow: #ffc107;
            --orange: #fd7e14;
            --purple: #6f42c1;
            --card-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            --card-shadow-hover: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            --card-shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.175);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--gray-800);
            overflow-x: hidden;
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-green);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-green);
        }

        /* Navigation Bar */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            padding: 1rem 0;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: var(--card-shadow-hover);
            padding: 0.5rem 0;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-green) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--dark-green) !important;
            transform: scale(1.05);
        }

        .navbar-brand i {
            font-size: 2.2rem;
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-nav .nav-link {
            color: var(--gray-700) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-green) !important;
            background-color: rgba(40, 167, 69, 0.1);
        }

        .btn-login {
            background: transparent;
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-right: 0.5rem;
        }

        .btn-login:hover {
            background: var(--primary-green);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            color: white;
            border-radius: 25px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.9), rgba(32, 201, 151, 0.9), rgba(64, 224, 208, 0.9)),
                        url('/placeholder.svg?height=800&width=1200') center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            color: white;
            text-align: center;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            font-weight: 400;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: white;
            color: var(--primary-green);
            border: none;
            border-radius: 50px;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow-hover);
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-hero-primary:hover {
            background: var(--gray-100);
            color: var(--dark-green);
            transform: translateY(-3px);
            box-shadow: var(--card-shadow-lg);
        }

        .btn-hero-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
            border-radius: 50px;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-hero-secondary:hover {
            background: white;
            color: var(--primary-green);
            transform: translateY(-3px);
            box-shadow: var(--card-shadow-lg);
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
            pointer-events: none;
            color: white;
        }

        .floating-element:nth-child(1) {
            top: 15%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 25%;
            right: 15%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            bottom: 30%;
            left: 20%;
            animation-delay: 4s;
        }

        .floating-element:nth-child(4) {
            bottom: 20%;
            right: 10%;
            animation-delay: 1s;
        }

        .floating-element:nth-child(5) {
            top: 50%;
            left: 5%;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(10deg); }
        }

        /* Features Section */
        .features-section {
            padding: 6rem 0;
            background: var(--light-bg);
            position: relative;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--gray-900);
        }

        .section-subtitle {
            font-size: 1.2rem;
            text-align: center;
            color: var(--gray-600);
            margin-bottom: 4rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-green), var(--secondary-green), var(--accent-green));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--card-shadow-lg);
        }

        .feature-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            margin: 0 auto 2rem;
            position: relative;
            overflow: hidden;
        }

        .feature-icon.register {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        }

        .feature-icon.earn {
            background: linear-gradient(135deg, var(--yellow), var(--orange));
        }

        .feature-icon.redeem {
            background: linear-gradient(135deg, var(--purple), var(--blue));
        }

        .feature-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .feature-card:hover .feature-icon::before {
            left: 100%;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--gray-900);
        }

        .feature-description {
            color: var(--gray-600);
            line-height: 1.8;
            font-size: 1rem;
        }

        /* Statistics Section */
        .stats-section {
            padding: 4rem 0;
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
        }

        .stat-item {
            text-align: center;
            padding: 2rem 1rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 500;
        }

        /* CTA Section */
        .cta-section {
            padding: 6rem 0;
            background: var(--white);
            text-align: center;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--gray-900);
        }

        .cta-description {
            font-size: 1.2rem;
            color: var(--gray-600);
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Footer */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 4rem 0 2rem;
        }

        .footer-brand {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-brand i {
            font-size: 2rem;
            color: var(--secondary-green);
        }

        .footer-description {
            color: var(--gray-300);
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--secondary-green);
        }

        .footer-link {
            color: var(--gray-300);
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            color: var(--secondary-green);
            padding-left: 0.5rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-link {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gray-800);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .social-link:hover {
            background: var(--secondary-green);
            color: white;
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid var(--gray-800);
            padding-top: 2rem;
            margin-top: 3rem;
            text-align: center;
            color: var(--gray-400);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: var(--card-shadow-lg);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            border: none;
            padding: 2rem;
            position: relative;
        }

        .modal-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-green), var(--secondary-green), var(--primary-green));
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
            padding: 2.5rem;
            background: rgba(255, 255, 255, 0.98);
        }

        .form-floating {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-floating .form-control {
            border: 2px solid var(--gray-300);
            border-radius: 12px;
            padding: 1rem 1rem 1rem 3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            height: 60px;
        }

        .form-floating .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
            background: var(--white);
        }

        .form-floating .form-control:valid {
            border-color: var(--primary-green);
        }

        .form-floating .form-control:invalid {
            border-color: var(--red);
        }

        .form-floating label {
            padding-left: 3rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        .form-floating .form-control:focus ~ label,
        .form-floating .form-control:not(:placeholder-shown) ~ label {
            color: var(--primary-green);
            font-weight: 600;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-600);
            font-size: 1.1rem;
            z-index: 5;
            transition: all 0.3s ease;
        }

        .form-floating .form-control:focus ~ .input-icon {
            color: var(--primary-green);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
        }

        .form-check-input {
            width: 1.2rem;
            height: 1.2rem;
            border: 2px solid var(--gray-300);
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .form-check-input:checked {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .form-check-label {
            color: var(--gray-700);
            font-weight: 500;
            cursor: pointer;
        }

        .btn-modal-primary {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            color: white;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-modal-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-modal-primary:hover::before {
            left: 100%;
        }

        .btn-modal-primary:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
        }

        .btn-modal-primary:disabled {
            background: var(--gray-300);
            cursor: not-allowed;
            transform: none;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn-hero-primary,
            .btn-hero-secondary {
                width: 100%;
                max-width: 300px;
            }

            .section-title {
                font-size: 2rem;
            }

            .feature-card {
                padding: 2rem 1.5rem;
                margin-bottom: 2rem;
            }

            .feature-icon {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .navbar-brand {
                font-size: 1.5rem;
            }

            .navbar-brand i {
                font-size: 1.8rem;
            }

            .floating-element {
                display: none;
            }

            .modal-body {
                padding: 2rem 1.5rem;
            }

            .social-links {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .hero-subtitle {
                font-size: 1rem;
            }

            .btn-hero-primary,
            .btn-hero-secondary {
                padding: 0.875rem 2rem;
                font-size: 1rem;
            }

            .feature-card {
                padding: 1.5rem 1rem;
            }

            .modal-header {
                padding: 1.5rem;
            }

            .modal-body {
                padding: 1.5rem;
            }
        }

        /* Animation Classes */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in-up.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.6s ease;
        }

        .scale-in.animate {
            opacity: 1;
            transform: scale(1);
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

        /* Error Shake Animation */
        .shake {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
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
            .feature-card {
                border: 2px solid var(--gray-800);
            }

            .form-control {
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
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <img src="{{ asset('build/img/logo_mini_manzana.png') }}" width="10%">
                EcoRecicla
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Características</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Acerca de</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contacto</a>
                    </li>
                </ul>

                <div class="d-flex gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('home') }}" type="button" class="btn btn-login">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" type="button" class="btn btn-login">
                                <i class="fas fa-sign-in-alt"></i>
                                Iniciar Sesión
                            </a>
                            <button type="button" class="btn btn-register" disabled>
                                <i class="fas fa-user-plus"></i>
                                Registrarse
                            </button>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <!-- Floating Background Elements -->
        <div class="floating-element">
            <i class="fas fa-recycle fa-4x"></i>
        </div>
        <div class="floating-element">
            <i class="fas fa-leaf fa-3x"></i>
        </div>
        <div class="floating-element">
            <i class="fas fa-seedling fa-3x"></i>
        </div>
        <div class="floating-element">
            <i class="fas fa-tree fa-4x"></i>
        </div>
        <div class="floating-element">
            <i class="fas fa-globe-americas fa-3x"></i>
        </div>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                        <h1 class="hero-title">Bienvenido a EcoRecicla</h1>
                        <p class="hero-subtitle">
                            Recicla, gana ekomeritos y ayuda al planeta.
                            Únete a la revolución verde y convierte tus residuos en recompensas.
                        </p>
                        <div class="hero-buttons" data-aos="fade-up" data-aos-delay="200">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ route('home') }}" type="button" class="btn btn-hero-primary">
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" type="button" class="btn btn-hero-primary">
                                        <i class="fas fa-sign-in-alt"></i>
                                        Iniciar Sesión
                                    </a>
                                    <button type="button" class="btn btn-hero-secondary" disabled>
                                        <i class="fas fa-user-plus"></i>
                                        Registrarse
                                    </button>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title" data-aos="fade-up">¿Cómo Funciona?</h2>
                    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">
                        Descubre lo fácil que es contribuir al medio ambiente mientras ganas recompensas
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon register">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h3 class="feature-title">Registra tus Materiales</h3>
                        <p class="feature-description">
                            Registra fácilmente todos tus materiales reciclables en nuestra plataforma.
                            Desde plásticos hasta papel, cada material cuenta para el planeta.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon earn">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h3 class="feature-title">Gana Ekomeritos</h3>
                        <p class="feature-description">
                            Por cada entrega de materiales reciclables, acumula ekomeritos.
                            Mientras más recicles, más puntos obtienes para canjear.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon redeem">
                            <i class="fas fa-gift"></i>
                        </div>
                        <h3 class="feature-title">Canjea en Aliados</h3>
                        <p class="feature-description">
                            Utiliza tus ekomeritos en nuestra red de comercios aliados.
                            Descuentos, productos y servicios te esperan como recompensa.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section" data-aos="fade-up">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number" data-count="15000">0</span>
                        <span class="stat-label">Usuarios Activos</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number" data-count="250000">0</span>
                        <span class="stat-label">Kg Reciclados</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number" data-count="500">0</span>
                        <span class="stat-label">Comercios Aliados</span>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-item">
                        <span class="stat-number" data-count="1200000">0</span>
                        <span class="stat-label">Ekomeritos Canjeados</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="about" class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="cta-title" data-aos="fade-up">¿Listo para Comenzar?</h2>
                    <p class="cta-description" data-aos="fade-up" data-aos-delay="100">
                        Únete a miles de usuarios que ya están haciendo la diferencia.
                        Comienza tu viaje hacia un futuro más sostenible hoy mismo.
                    </p>
                    <div data-aos="fade-up" data-aos-delay="200">
                        <a href="{{ route('login') }}" type="button" class="btn btn-hero-primary">
                            <i class="fas fa-rocket"></i>
                            Comenzar Ahora
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <i class="fas fa-recycle"></i>
                        EcoRecicla
                    </div>
                    <p class="footer-description">
                        Transformamos la manera en que las personas reciclan,
                        creando un impacto positivo en el medio ambiente mientras
                        recompensamos las acciones sostenibles.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Enlaces</h5>
                    <a href="#home" class="footer-link">Inicio</a>
                    <a href="#features" class="footer-link">Características</a>
                    <a href="#about" class="footer-link">Acerca de</a>
                    <a href="#contact" class="footer-link">Contacto</a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Soporte</h5>
                    <a href="#" class="footer-link">Centro de Ayuda</a>
                    <a href="#" class="footer-link">Términos de Servicio</a>
                    <a href="#" class="footer-link">Política de Privacidad</a>
                    <a href="#" class="footer-link">FAQ</a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5 class="footer-title">Contacto</h5>
                    <a href="mailto:info@ecorecicla.com" class="footer-link">
                        <i class="fas fa-envelope me-2"></i>
                        info@ecorecicla.com
                    </a>
                    <a href="tel:+573001234567" class="footer-link">
                        <i class="fas fa-phone me-2"></i>
                        +57 300 123 4567
                    </a>
                    <a href="#" class="footer-link">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Bogotá, Colombia
                    </a>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} EcoRecicla. Todos los derechos reservados. Hecho con 💚 para el planeta.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">
                        <i class="fas fa-sign-in-alt"></i>
                        Iniciar Sesión
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="loginForm" novalidate>
                        <div class="form-floating">
                            <input type="email" class="form-control" id="loginEmail" placeholder="correo@ejemplo.com" required>
                            <label for="loginEmail">Correo electrónico o usuario</label>
                            <i class="fas fa-envelope input-icon"></i>
                            <div class="invalid-feedback">
                                Por favor ingrese un correo electrónico válido.
                            </div>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="loginPassword" placeholder="Contraseña" required minlength="6">
                            <label for="loginPassword">Contraseña</label>
                            <i class="fas fa-lock input-icon"></i>
                            <div class="invalid-feedback">
                                La contraseña debe tener al menos 6 caracteres.
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="loginRemember">
                            <label class="form-check-label" for="loginRemember">
                                Recordar sesión
                            </label>
                        </div>

                        <button type="submit" class="btn-modal-primary" id="loginBtn">
                            <i class="fas fa-sign-in-alt"></i>
                            Iniciar Sesión
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            ¿No tienes cuenta?
                            <a href="#" class="text-decoration-none" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">
                                Regístrate aquí
                            </a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">
                        <i class="fas fa-user-plus"></i>
                        Crear Cuenta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="registerForm" novalidate>
                        <div class="form-floating">
                            <input type="text" class="form-control" id="registerName" placeholder="Nombre completo" required minlength="2">
                            <label for="registerName">Nombre completo</label>
                            <i class="fas fa-user input-icon"></i>
                            <div class="invalid-feedback">
                                Por favor ingrese su nombre completo (mínimo 2 caracteres).
                            </div>
                        </div>

                        <div class="form-floating">
                            <input type="email" class="form-control" id="registerEmail" placeholder="correo@ejemplo.com" required>
                            <label for="registerEmail">Correo electrónico</label>
                            <i class="fas fa-envelope input-icon"></i>
                            <div class="invalid-feedback">
                                Por favor ingrese un correo electrónico válido.
                            </div>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="registerPassword" placeholder="Contraseña" required minlength="6">
                            <label for="registerPassword">Contraseña</label>
                            <i class="fas fa-lock input-icon"></i>
                            <div class="invalid-feedback">
                                La contraseña debe tener al menos 6 caracteres.
                            </div>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="registerConfirmPassword" placeholder="Confirmar contraseña" required minlength="6">
                            <label for="registerConfirmPassword">Confirmar contraseña</label>
                            <i class="fas fa-lock input-icon"></i>
                            <div class="invalid-feedback">
                                Las contraseñas no coinciden.
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="registerTerms" required>
                            <label class="form-check-label" for="registerTerms">
                                Acepto los <a href="#" class="text-decoration-none">términos y condiciones</a>
                            </label>
                            <div class="invalid-feedback">
                                Debe aceptar los términos y condiciones.
                            </div>
                        </div>

                        <button type="submit" class="btn-modal-primary" id="registerBtn">
                            <i class="fas fa-user-plus"></i>
                            Crear Cuenta
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            ¿Ya tienes cuenta?
                            <a href="#" class="text-decoration-none" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
                                Inicia sesión aquí
                            </a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Global variables
        let isLoginLoading = false;
        let isRegisterLoading = false;

        // Initialize
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true,
                offset: 100
            });

            setupNavbarScroll();
            setupFormValidation();
            setupEventListeners();
            animateCounters();
            setupSmoothScrolling();

            // Show welcome message after a delay
            // setTimeout(() => {
            //     showWelcomeMessage();
            // }, 2000);
        });

        // Setup navbar scroll effect
        function setupNavbarScroll() {
            $(window).scroll(function() {
                const navbar = $('#mainNavbar');
                if ($(window).scrollTop() > 50) {
                    navbar.addClass('scrolled');
                } else {
                    navbar.removeClass('scrolled');
                }
            });
        }

        // Setup smooth scrolling
        function setupSmoothScrolling() {
            $('a[href^="#"]').on('click', function(e) {
                e.preventDefault();
                const target = $(this.getAttribute('href'));
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 800);
                }
            });
        }

        // Setup form validation
        function setupFormValidation() {
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');

            // Login form validation
            loginForm.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();

                if (loginForm.checkValidity()) {
                    handleLogin();
                } else {
                    // Add shake animation to invalid fields
                    $('.form-control:invalid').closest('.form-floating').addClass('shake');
                    setTimeout(() => {
                        $('.form-floating').removeClass('shake');
                    }, 500);
                }

                loginForm.classList.add('was-validated');
            });

            // Register form validation
            registerForm.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();

                // Check password confirmation
                const password = $('#registerPassword').val();
                const confirmPassword = $('#registerConfirmPassword').val();

                if (password !== confirmPassword) {
                    $('#registerConfirmPassword')[0].setCustomValidity('Las contraseñas no coinciden');
                } else {
                    $('#registerConfirmPassword')[0].setCustomValidity('');
                }

                if (registerForm.checkValidity()) {
                    handleRegister();
                } else {
                    // Add shake animation to invalid fields
                    $('.form-control:invalid').closest('.form-floating').addClass('shake');
                    setTimeout(() => {
                        $('.form-floating').removeClass('shake');
                    }, 500);
                }

                registerForm.classList.add('was-validated');
            });

            // Real-time validation
            $('.form-control').on('input blur', function() {
                validateField(this);
            });

            // Password confirmation validation
            $('#registerConfirmPassword').on('input', function() {
                const password = $('#registerPassword').val();
                const confirmPassword = $(this).val();

                if (password !== confirmPassword) {
                    this.setCustomValidity('Las contraseñas no coinciden');
                } else {
                    this.setCustomValidity('');
                }

                validateField(this);
            });
        }

        // Setup event listeners
        function setupEventListeners() {
            // Enter key handling for login
            $('#loginEmail, #loginPassword').on('keypress', function(e) {
                if (e.which === 13 && !isLoginLoading) {
                    $('#loginForm').submit();
                }
            });

            // Enter key handling for register
            $('#registerName, #registerEmail, #registerPassword, #registerConfirmPassword').on('keypress', function(e) {
                if (e.which === 13 && !isRegisterLoading) {
                    $('#registerForm').submit();
                }
            });

            // Clear validation on modal close
            $('.modal').on('hidden.bs.modal', function() {
                const forms = $(this).find('form');
                forms.each(function() {
                    this.classList.remove('was-validated');
                    $(this).find('.form-control').removeClass('is-valid is-invalid').val('');
                    $(this).find('.form-check-input').prop('checked', false);
                });
            });

            // Modal switching
            $('[data-bs-toggle="modal"]').on('click', function() {
                const targetModal = $(this).data('bs-target');
                if (targetModal) {
                    setTimeout(() => {
                        $(targetModal).find('.form-control').first().focus();
                    }, 500);
                }
            });
        }

        // Validate individual field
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

        // Handle login
        function handleLogin() {
            if (isLoginLoading) return;

            const email = $('#loginEmail').val().trim();
            const password = $('#loginPassword').val();
            const remember = $('#loginRemember').is(':checked');

            // Show loading state
            setLoginLoadingState(true);

            // Simulate API call
            setTimeout(() => {
                // Demo credentials check
                if (isValidCredentials(email, password)) {
                    handleLoginSuccess(email, remember);
                } else {
                    handleLoginError();
                }

                setLoginLoadingState(false);
            }, 2000);
        }

        // Handle register
        function handleRegister() {
            if (isRegisterLoading) return;

            const name = $('#registerName').val().trim();
            const email = $('#registerEmail').val().trim();
            const password = $('#registerPassword').val();
            const terms = $('#registerTerms').is(':checked');

            // Show loading state
            setRegisterLoadingState(true);

            // Simulate API call
            setTimeout(() => {
                // Check if email already exists (demo)
                if (isEmailTaken(email)) {
                    handleRegisterError('Este correo electrónico ya está registrado');
                } else {
                    handleRegisterSuccess(name, email);
                }

                setRegisterLoadingState(false);
            }, 2500);
        }

        // Check demo credentials
        function isValidCredentials(email, password) {
            const validCredentials = [
                { email: 'admin@ecorecicla.com', password: 'admin123' },
                { email: 'usuario@ecorecicla.com', password: 'usuario123' },
                { email: 'demo@ecorecicla.com', password: 'demo123' }
            ];

            return validCredentials.some(cred =>
                cred.email.toLowerCase() === email.toLowerCase() &&
                cred.password === password
            );
        }

        // Check if email is taken (demo)
        function isEmailTaken(email) {
            const takenEmails = [
                'admin@ecorecicla.com',
                'usuario@ecorecicla.com',
                'demo@ecorecicla.com',
                'test@test.com'
            ];

            return takenEmails.some(takenEmail =>
                takenEmail.toLowerCase() === email.toLowerCase()
            );
        }

        // Handle successful login
        function handleLoginSuccess(email, remember) {
            // Store session info
            if (remember) {
                localStorage.setItem('ecorecicla_remember', email);
            } else {
                localStorage.removeItem('ecorecicla_remember');
            }

            sessionStorage.setItem('ecorecicla_user', email);

            // Success animation
            $('#loginBtn').html('<i class="fas fa-check success-checkmark"></i> ¡Bienvenido!');

            // Close modal and show success message
            setTimeout(() => {
                $('#loginModal').modal('hide');

                Swal.fire({
                    title: '¡Bienvenido a EcoRecicla!',
                    text: `Has iniciado sesión exitosamente como ${email}`,
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'Ir al Dashboard',
                    timer: 4000,
                    timerProgressBar: true,
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                }).then(() => {
                    // Simulate redirect to dashboard
                    console.log('Redirecting to dashboard...');
                    // window.location.href = 'dashboard.html';
                });
            }, 1000);
        }

        // Handle successful register
        function handleRegisterSuccess(name, email) {
            // Success animation
            $('#registerBtn').html('<i class="fas fa-check success-checkmark"></i> ¡Cuenta Creada!');

            // Close modal and show success message
            setTimeout(() => {
                $('#registerModal').modal('hide');

                Swal.fire({
                    title: '¡Cuenta Creada Exitosamente!',
                    html: `
                        <p>¡Hola <strong>${name}</strong>!</p>
                        <p>Tu cuenta ha sido creada con el email: <strong>${email}</strong></p>
                        <p>Ya puedes comenzar a reciclar y ganar ekomeritos.</p>
                    `,
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'Comenzar a Reciclar',
                    timer: 5000,
                    timerProgressBar: true
                }).then(() => {
                    // Auto-login after registration
                    sessionStorage.setItem('ecorecicla_user', email);
                    console.log('Auto-login and redirecting to dashboard...');
                    // window.location.href = 'dashboard.html';
                });
            }, 1000);
        }

        // Handle login error
        function handleLoginError() {
            // Add shake animation to modal
            $('.modal-content').addClass('shake');
            setTimeout(() => {
                $('.modal-content').removeClass('shake');
            }, 500);

            // Show error message
            Swal.fire({
                title: 'Error de Autenticación',
                text: 'Credenciales incorrectas. Por favor verifica tu email y contraseña.',
                icon: 'error',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Intentar de nuevo',
                footer: '<small>Credenciales de prueba: demo@ecorecicla.com / demo123</small>'
            });

            // Clear password field
            $('#loginPassword').val('').focus();
        }

        // Handle register error
        function handleRegisterError(message) {
            // Add shake animation to modal
            $('.modal-content').addClass('shake');
            setTimeout(() => {
                $('.modal-content').removeClass('shake');
            }, 500);

            // Show error message
            Swal.fire({
                title: 'Error en el Registro',
                text: message,
                icon: 'error',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Intentar de nuevo'
            });
        }

        // Set login loading state
        function setLoginLoadingState(loading) {
            isLoginLoading = loading;
            const $loginBtn = $('#loginBtn');

            if (loading) {
                $loginBtn.prop('disabled', true);
                $loginBtn.html('<span class="loading-spinner"></span> Iniciando sesión...');
            } else {
                $loginBtn.prop('disabled', false);
                $loginBtn.html('<i class="fas fa-sign-in-alt"></i> Iniciar Sesión');
            }
        }

        // Set register loading state
        function setRegisterLoadingState(loading) {
            isRegisterLoading = loading;
            const $registerBtn = $('#registerBtn');

            if (loading) {
                $registerBtn.prop('disabled', true);
                $registerBtn.html('<span class="loading-spinner"></span> Creando cuenta...');
            } else {
                $registerBtn.prop('disabled', false);
                $registerBtn.html('<i class="fas fa-user-plus"></i> Crear Cuenta');
            }
        }

        // Animate counters
        function animateCounters() {
            const counters = $('.stat-number');
            let animated = false;

            $(window).scroll(function() {
                const statsSection = $('.stats-section');
                const scrollTop = $(window).scrollTop();
                const elementTop = statsSection.offset().top;
                const elementHeight = statsSection.height();
                const windowHeight = $(window).height();

                if (!animated && scrollTop > elementTop - windowHeight + elementHeight / 2) {
                    animated = true;

                    counters.each(function() {
                        const $this = $(this);
                        const target = parseInt($this.data('count'));
                        const duration = 2000;
                        const steps = 60;
                        const increment = target / steps;
                        let current = 0;

                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= target) {
                                current = target;
                                clearInterval(timer);
                            }

                            $this.text(Math.floor(current).toLocaleString('es-CO'));
                        }, duration / steps);
                    });
                }
            });
        }

        // Show welcome message
        function showWelcomeMessage() {
            // Check if user has seen this before
            if (localStorage.getItem('ecorecicla_welcome_shown')) {
                return;
            }

            Swal.fire({
                title: '¡Bienvenido a EcoRecicla! 🌱',
                html: `
                    <div style="text-align: left; margin: 1rem 0;">
                        <p><strong>¿Nuevo aquí?</strong> Te ayudamos a comenzar:</p>
                        <ul style="text-align: left;">
                            <li>📝 <strong>Regístrate</strong> para crear tu cuenta</li>
                            <li>♻️ <strong>Registra</strong> tus materiales reciclables</li>
                            <li>🪙 <strong>Gana ekomeritos</strong> por cada entrega</li>
                            <li>🎁 <strong>Canjea</strong> en comercios aliados</li>
                        </ul>
                        <p style="margin-top: 1rem;"><strong>Credenciales de prueba:</strong></p>
                        <p style="font-family: monospace; background: #f8f9fa; padding: 0.5rem; border-radius: 4px;">
                            📧 demo@ecorecicla.com<br>
                            🔑 demo123
                        </p>
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#28a745',
                confirmButtonText: '¡Comenzar!',
                showCancelButton: true,
                cancelButtonText: 'Más tarde',
                cancelButtonColor: '#6c757d',
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    // Scroll to features section
                    $('html, body').animate({
                        scrollTop: $('#features').offset().top - 80
                    }, 800);
                }
            });

            // Mark as shown
            localStorage.setItem('ecorecicla_welcome_shown', 'true');
        }

        // Load remembered email on page load
        $(document).ready(function() {
            const rememberedEmail = localStorage.getItem('ecorecicla_remember');
            if (rememberedEmail) {
                $('#loginEmail').val(rememberedEmail);
                $('#loginRemember').prop('checked', true);
            }
        });

        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            // Ctrl/Cmd + L to open login modal
            if ((e.ctrlKey || e.metaKey) && e.key === 'l') {
                e.preventDefault();
                $('#loginModal').modal('show');
            }

            // Ctrl/Cmd + R to open register modal
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                $('#registerModal').modal('show');
            }

            // Escape to close modals
            if (e.key === 'Escape') {
                $('.modal').modal('hide');
            }
        });

        // Auto-focus management
        $('#loginModal').on('shown.bs.modal', function() {
            $('#loginEmail').focus();
        });

        $('#registerModal').on('shown.bs.modal', function() {
            $('#registerName').focus();
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        $('.fade-in-up, .scale-in').each(function() {
            observer.observe(this);
        });

        // Parallax effect for hero section
        $(window).scroll(function() {
            const scrolled = $(window).scrollTop();
            const parallax = $('.hero-section');
            const speed = scrolled * 0.5;

            parallax.css('transform', `translateY(${speed}px)`);
        });

        // Form reset on page visibility change
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                // Reset any loading states
                setLoginLoadingState(false);
                setRegisterLoadingState(false);
            }
        });

        // Handle navbar collapse on mobile
        $('.navbar-nav .nav-link').on('click', function() {
            $('.navbar-collapse').collapse('hide');
        });

        // Preload images for better performance
        function preloadImages() {
            const images = [
                '/placeholder.svg?height=800&width=1200'
            ];

            images.forEach(src => {
                const img = new Image();
                img.src = src;
            });
        }

        // Call preload on page load
        $(window).on('load', preloadImages);

        // Service Worker registration (for PWA capabilities)
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js')
                    .then(function(registration) {
                        console.log('ServiceWorker registration successful');
                    })
                    .catch(function(err) {
                        console.log('ServiceWorker registration failed');
                    });
            });
        }

        // Add to home screen prompt
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;

            // Show install button or banner
            setTimeout(() => {
                if (deferredPrompt) {
                    Swal.fire({
                        title: '¡Instala EcoRecicla!',
                        text: 'Instala nuestra app para una mejor experiencia',
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonText: 'Instalar',
                        cancelButtonText: 'Más tarde',
                        confirmButtonColor: '#28a745'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            deferredPrompt.prompt();
                            deferredPrompt.userChoice.then((choiceResult) => {
                                deferredPrompt = null;
                            });
                        }
                    });
                }
            }, 10000);
        });

        // Handle online/offline status
        window.addEventListener('online', function() {
            Swal.fire({
                title: 'Conexión Restaurada',
                text: 'Ya puedes usar todas las funciones de EcoRecicla',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        });

        window.addEventListener('offline', function() {
            Swal.fire({
                title: 'Sin Conexión',
                text: 'Algunas funciones pueden no estar disponibles',
                icon: 'warning',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        });
    </script>
</body>
</html>
