@extends('layouts.app')

@section('content')
    <div class="login-card">
        <!-- Logo Section -->
        <div class="logo-section">
            <div class="logo-icon">
                <img src="{{ asset('build/img/logo_blanco.png') }}" width="70%">
            </div>
            <h1 class="logo-title">EcoRecicla</h1>
            <p class="logo-subtitle">Sistema de Gestión de Reciclaje</p>
        </div>

        <!-- Login Form -->
        <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf
            <!-- Email/Username Field -->
            <div class="form-floating">
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" autofocus id="email" placeholder="correo@ejemplo.com" required>
                <label for="email">Correo electrónico o usuario</label>
                <i class="fas fa-envelope input-icon"></i>
                <div class="invalid-feedback">
                    Por favor ingrese un correo electrónico válido.
                </div>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="form-floating">
                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" id="password" placeholder="Contraseña" required minlength="6">
                <label for="password">Contraseña</label>
                <i class="fas fa-lock input-icon"></i>
                <div class="invalid-feedback">
                    La contraseña debe tener al menos 6 caracteres.
                </div>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="remember-section">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} id="rememberMe">
                    <label class="form-check-label" for="rememberMe">
                        Recordarme
                    </label>
                </div>
            </div>

            <!-- Login Button -->
            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i>
                Iniciar Sesión
            </button>

            <!-- Links Section -->
            <div class="links-section">
                <a href="#" class="forgot-password" data-bs-toggle="modal" data-bs-target="#recoveryModal">
                    <i class="fas fa-key"></i>
                    ¿Olvidaste tu contraseña?
                </a>
                <div class="register-link">
                    ¿No tienes cuenta? <a href="{{ route('register') }}">Registrarse</a>
                </div>
            </div>
        </form>
    </div>
{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection

@section('modal')
    <!-- Password Recovery Modal -->
    <div class="modal fade" id="recoveryModal" tabindex="-1" aria-labelledby="recoveryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="recoveryModalLabel">
                        <i class="fas fa-key"></i>
                        Recuperar Contraseña
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="recovery-description">
                        Ingresa tu correo electrónico y te enviaremos las instrucciones para restablecer tu contraseña.
                    </p>
                    <form id="recoveryForm" novalidate>
                        <div class="form-floating">
                            <input type="email" class="form-control" id="recoveryEmail" placeholder="correo@ejemplo.com" required>
                            <label for="recoveryEmail">Correo electrónico</label>
                            <i class="fas fa-envelope input-icon"></i>
                            <div class="invalid-feedback">
                                Por favor ingrese un correo electrónico válido.
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="button" class="btn-recovery" onclick="sendRecoveryEmail()">
                        <i class="fas fa-paper-plane"></i>
                        Enviar Instrucciones
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        // Global variables
        let isLoading = false;

        // Initialize
        $(document).ready(function() {
            setupFormValidation();
            setupEventListeners();

            // Focus first input
            $('#email').focus();

            // Demo credentials hint
            setTimeout(() => {
                showDemoCredentials();
            }, 2000);
        });

        // Setup form validation
        function setupFormValidation() {
            const loginForm = document.getElementById('loginForm');
            const recoveryForm = document.getElementById('recoveryForm');

            // // Login form validation
            // loginForm.addEventListener('submit', function(event) {
            //     event.preventDefault();
            //     event.stopPropagation();

            //     if (loginForm.checkValidity()) {
            //         handleLogin();
            //     } else {
            //         // Add shake animation to invalid fields
            //         $('.form-control:invalid').closest('.form-floating').addClass('shake');
            //         setTimeout(() => {
            //             $('.form-floating').removeClass('shake');
            //         }, 500);
            //     }

            //     loginForm.classList.add('was-validated');
            // });

            // // Recovery form validation
            // recoveryForm.addEventListener('submit', function(event) {
            //     event.preventDefault();
            //     event.stopPropagation();

            //     if (recoveryForm.checkValidity()) {
            //         sendRecoveryEmail();
            //     }

            //     recoveryForm.classList.add('was-validated');
            // });

            // Real-time validation
            $('.form-control').on('input blur', function() {
                validateField(this);
            });
        }

        // Setup event listeners
        function setupEventListeners() {
            // Enter key handling
            $('#email, #password').on('keypress', function(e) {
                if (e.which === 13 && !isLoading) {
                    $('#loginForm').submit();
                }
            });

            // Recovery modal enter key
            $('#recoveryEmail').on('keypress', function(e) {
                if (e.which === 13) {
                    sendRecoveryEmail();
                }
            });

            // Clear validation on modal close
            $('#recoveryModal').on('hidden.bs.modal', function() {
                $('#recoveryForm')[0].classList.remove('was-validated');
                $('#recoveryEmail').val('').removeClass('is-valid is-invalid');
            });

            // Password visibility toggle (could be added)
            $(document).on('keydown', function(e) {
                // Alt + P to toggle password visibility (accessibility)
                if (e.altKey && e.key === 'p') {
                    togglePasswordVisibility();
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
            if (isLoading) return;

            const email = $('#email').val().trim();
            const password = $('#password').val();
            const rememberMe = $('#rememberMe').is(':checked');

            // Show loading state
            setLoadingState(true);

            // Simulate API call
            setTimeout(() => {
                // Demo credentials check
                if (isValidCredentials(email, password)) {
                    handleLoginSuccess(email, rememberMe);
                } else {
                    handleLoginError();
                }

                setLoadingState(false);
            }, 2000);
        }

        // Check demo credentials
        function isValidCredentials(email, password) {
            const validCredentials = [
                { email: 'admin@ecorecicla.com', password: 'admin123' },
                { email: 'recolector@ecorecicla.com', password: 'recolector123' },
                { email: 'cliente@ecorecicla.com', password: 'cliente123' },
                { email: 'demo@ecorecicla.com', password: 'demo123' }
            ];

            return validCredentials.some(cred =>
                cred.email.toLowerCase() === email.toLowerCase() &&
                cred.password === password
            );
        }

        // Handle successful login
        function handleLoginSuccess(email, rememberMe) {
            // Store session info
            if (rememberMe) {
                localStorage.setItem('ecorecicla_remember', email);
            } else {
                localStorage.removeItem('ecorecicla_remember');
            }

            sessionStorage.setItem('ecorecicla_user', email);

            // Success animation
            $('#loginBtn').html('<i class="fas fa-check success-checkmark"></i> ¡Bienvenido!');

            // Show success message
            Swal.fire({
                title: '¡Bienvenido a EcoRecicla!',
                text: `Has iniciado sesión exitosamente como ${email}`,
                icon: 'success',
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Continuar',
                timer: 3000,
                timerProgressBar: true,
                showClass: {
                    popup: 'animate__animated animate__fadeInDown'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp'
                }
            }).then(() => {
                // Redirect based on user type
                redirectUser(email);
            });
        }

        // Handle login error
        function handleLoginError() {
            // Add shake animation to form
            $('.login-card').addClass('shake');
            setTimeout(() => {
                $('.login-card').removeClass('shake');
            }, 500);

            // Show error message
            Swal.fire({
                title: 'Error de Autenticación',
                text: 'Credenciales incorrectas. Por favor verifica tu email y contraseña.',
                icon: 'error',
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Intentar de nuevo',
                footer: '<small>Credenciales de prueba: admin@ecorecicla.com / admin123</small>'
            });

            // Clear password field
            $('#password').val('').focus();
        }

        // Set loading state
        function setLoadingState(loading) {
            isLoading = loading;
            const $loginBtn = $('#loginBtn');

            if (loading) {
                $loginBtn.prop('disabled', true);
                $loginBtn.html('<span class="loading-spinner"></span> Iniciando sesión...');
            } else {
                $loginBtn.prop('disabled', false);
                $loginBtn.html('<i class="fas fa-sign-in-alt"></i> Iniciar Sesión');
            }
        }

        // Send recovery email
        function sendRecoveryEmail() {
            const recoveryForm = document.getElementById('recoveryForm');

            if (!recoveryForm.checkValidity()) {
                recoveryForm.classList.add('was-validated');
                return;
            }

            const email = $('#recoveryEmail').val().trim();
            const $recoveryBtn = $('.btn-recovery');

            // Show loading state
            $recoveryBtn.prop('disabled', true);
            $recoveryBtn.html('<span class="loading-spinner"></span> Enviando...');

            // Simulate API call
            setTimeout(() => {
                $recoveryBtn.prop('disabled', false);
                $recoveryBtn.html('<i class="fas fa-paper-plane"></i> Enviar Instrucciones');

                // Close modal
                $('#recoveryModal').modal('hide');

                // Show success message
                Swal.fire({
                    title: '¡Correo Enviado!',
                    text: `Se han enviado las instrucciones de recuperación a ${email}`,
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'Entendido',
                    timer: 4000,
                    timerProgressBar: true
                });

                // Clear form
                $('#recoveryEmail').val('').removeClass('is-valid');
                recoveryForm.classList.remove('was-validated');

            }, 2000);
        }

        // Redirect user based on email
        function redirectUser(email) {
            let redirectUrl = 'dashboard.html'; // Default

            if (email.includes('admin')) {
                redirectUrl = 'dashboard-super-admin.html';
            } else if (email.includes('recolector')) {
                redirectUrl = 'home-recolector.html';
            } else if (email.includes('cliente')) {
                redirectUrl = 'dashboard-cliente.html';
            }

            // Simulate redirect
            console.log(`Redirecting to: ${redirectUrl}`);

            // In a real app, you would do:
            // window.location.href = redirectUrl;
        }

        // Show demo credentials
        function showDemoCredentials() {
            // Check if user has seen this before
            // if (localStorage.getItem('ecorecicla_demo_shown')) {
            //     return;
            // }

            Swal.fire({
                title: '¡Bienvenido a EcoRecicla!',
                html: `
                    <p>Puedes usar estas credenciales de demostración:</p>
                    <div style="text-align: left; margin: 1rem 0;">
                        <strong>Super Administrador:</strong><br>
                        📧 admin@ecorecicla.com<br>
                        🔑 admin123<br><br>

                        <strong>Recolector:</strong><br>
                        📧 recolector@ecorecicla.com<br>
                        🔑 recolector123<br><br>

                        <strong>Cliente:</strong><br>
                        📧 cliente@ecorecicla.com<br>
                        🔑 cliente123
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Probar ahora',
                showCancelButton: true,
                cancelButtonText: 'Cerrar',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#email').val('admin@ecorecicla.com');
                    $('#password').val('admin123');
                    $('#email').trigger('input');
                    $('#password').trigger('input');
                }
            });

            // Mark as shown
            localStorage.setItem('ecorecicla_demo_shown', 'true');
        }

        // Toggle password visibility (accessibility feature)
        function togglePasswordVisibility() {
            const $password = $('#password');
            const type = $password.attr('type') === 'password' ? 'text' : 'password';
            $password.attr('type', type);

            // Update icon
            const $icon = $password.siblings('.input-icon');
            $icon.removeClass('fa-lock fa-lock-open');
            $icon.addClass(type === 'password' ? 'fa-lock' : 'fa-lock-open');
        }

        // Load remembered email on page load
        $(document).ready(function() {
            const rememberedEmail = localStorage.getItem('ecorecicla_remember');
            if (rememberedEmail) {
                $('#email').val(rememberedEmail);
                $('#rememberMe').prop('checked', true);
                $('#email').trigger('input');
                $('#password').focus();
            }
        });

        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            // Ctrl/Cmd + Enter to submit
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                if (!$('#recoveryModal').hasClass('show')) {
                    $('#loginForm').submit();
                }
            }

            // Escape to clear form
            if (e.key === 'Escape' && !$('.modal').hasClass('show')) {
                $('#email, #password').val('');
                $('#rememberMe').prop('checked', false);
                $('.form-control').removeClass('is-valid is-invalid');
                $('#loginForm')[0].classList.remove('was-validated');
                $('#email').focus();
            }
        });

        // Auto-focus management
        $('#recoveryModal').on('shown.bs.modal', function() {
            $('#recoveryEmail').focus();
        });

        // Form reset on page visibility change
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                // Reset any loading states
                setLoadingState(false);
            }
        });
    </script>
@endsection
