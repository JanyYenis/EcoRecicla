@extends('layouts.index')

@section('css')
    <style>
        /* Profile Cards */
        .profile-card {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            border: none;
            transition: all 0.3s ease;
            height: 100%;
            margin-bottom: 2rem;
        }

        .profile-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .profile-card-header {
            display: flex;
            align-items: center;
            justify-content: between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-200);
        }

        .profile-card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .profile-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        }

        .profile-info-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: var(--gray-100);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .profile-info-item:hover {
            background: rgba(40, 167, 69, 0.05);
        }

        .profile-info-item:last-child {
            margin-bottom: 0;
        }

        .profile-info-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--primary-green);
            background: rgba(40, 167, 69, 0.1);
        }

        .profile-info-content {
            flex: 1;
        }

        .profile-info-label {
            font-size: 0.875rem;
            color: var(--gray-600);
            margin-bottom: 0.25rem;
            font-weight: 500;
        }

        .profile-info-value {
            font-size: 1rem;
            color: var(--gray-800);
            font-weight: 600;
            margin: 0;
        }

        /* Role Badge */
        .role-badge {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 15px;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: var(--card-shadow);
        }

        .role-badge i {
            font-size: 1.5rem;
        }

        /* Edit Profile Button */
        .btn-edit-profile {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            color: white;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: var(--card-shadow);
            width: 100%;
            justify-content: center;
        }

        .btn-edit-profile:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-hover);
            color: white;
        }
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-user-shield"></i>
                    Mi Perfil
                </h1>
                <p class="welcome-subtitle mb-0">
                    Gestiona tu información personal y configuración de cuenta
                </p>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="row g-4">
        <!-- Personal Data Card -->
        <div class="col-lg-8">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h2 class="profile-card-title">
                        <div class="profile-card-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        Datos Personales
                    </h2>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Nombre Completo</div>
                        <div class="profile-info-value" id="displayName">Carlos Alberto Rodríguez Martínez</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Documento de Identidad</div>
                        <div class="profile-info-value" id="displayDocument">1.234.567.890</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Correo Electrónico</div>
                        <div class="profile-info-value" id="displayEmail">carlos.rodriguez@ecorecicla.com</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Teléfono</div>
                        <div class="profile-info-value" id="displayPhone">+57 301 234 5678</div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="button" class="btn-edit-profile" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="fas fa-edit"></i>
                        Editar Perfil
                    </button>
                </div>
            </div>
        </div>

        <!-- Role Information Card -->
        <div class="col-lg-4">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h2 class="profile-card-title">
                        <div class="profile-card-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        Información del Rol
                    </h2>
                </div>

                <div class="role-badge">
                    <i class="fas fa-crown"></i>
                    Super Administrador
                </div>

                <div class="mt-4">
                    <div class="profile-info-item">
                        <div class="profile-info-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="profile-info-content">
                            <div class="profile-info-label">Fecha de Registro</div>
                            <div class="profile-info-value">15 de Enero, 2024</div>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <div class="profile-info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="profile-info-content">
                            <div class="profile-info-label">Último Acceso</div>
                            <div class="profile-info-value">Hoy, 14:30 PM</div>
                        </div>
                    </div>

                    <div class="profile-info-item">
                        <div class="profile-info-icon">
                            <i class="fas fa-key"></i>
                        </div>
                        <div class="profile-info-content">
                            <div class="profile-info-label">Permisos</div>
                            <div class="profile-info-value">Acceso Total</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modal')
    @component('perfil.modals.editar')
    @endcomponent
@endsection

@section('js')
    <script>
        // Initialize
        $(document).ready(function() {
            setupFormValidation();
            setupPasswordValidation();
        });

        // Setup form validation
        function setupFormValidation() {
            const form = document.getElementById('editProfileForm');

            // Add Bootstrap validation classes
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                event.stopPropagation();

                if (form.checkValidity()) {
                    saveProfile();
                }

                form.classList.add('was-validated');
            });

            // Real-time validation
            const inputs = form.querySelectorAll('input[required]');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('is-invalid')) {
                        validateField(this);
                    }
                });
            });
        }

        // Setup password validation
        function setupPasswordValidation() {
            const currentPassword = $('#editCurrentPassword');
            const newPassword = $('#editNewPassword');
            const confirmPassword = $('#editConfirmPassword');

            // Validate password requirements
            newPassword.on('input', function() {
                const password = $(this).val();
                const isValid = password.length === 0 || password.length >= 8;

                if (isValid) {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }

                // Revalidate confirm password if it has value
                if (confirmPassword.val()) {
                    validatePasswordMatch();
                }
            });

            // Validate password match
            confirmPassword.on('input', function() {
                validatePasswordMatch();
            });

            // Validate current password requirement
            currentPassword.on('input', function() {
                const hasNewPassword = newPassword.val().length > 0;
                const hasCurrentPassword = $(this).val().length > 0;

                if (hasNewPassword && !hasCurrentPassword) {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                } else if (hasCurrentPassword || !hasNewPassword) {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                }
            });

            // Check if current password is required when new password is entered
            newPassword.on('input', function() {
                const hasNewPassword = $(this).val().length > 0;
                const currentPasswordField = currentPassword[0];

                if (hasNewPassword) {
                    currentPasswordField.setAttribute('required', 'required');
                } else {
                    currentPasswordField.removeAttribute('required');
                    currentPassword.removeClass('is-invalid is-valid');
                    confirmPassword.removeClass('is-invalid is-valid');
                }
            });
        }

        // Validate password match
        function validatePasswordMatch() {
            const newPassword = $('#editNewPassword').val();
            const confirmPassword = $('#editConfirmPassword');
            const confirmValue = confirmPassword.val();

            if (confirmValue.length === 0) {
                confirmPassword.removeClass('is-invalid is-valid');
                return;
            }

            if (newPassword === confirmValue) {
                confirmPassword.removeClass('is-invalid').addClass('is-valid');
            } else {
                confirmPassword.removeClass('is-valid').addClass('is-invalid');
            }
        }

        // Validate individual field
        function validateField(field) {
            const isValid = field.checkValidity();

            if (isValid) {
                $(field).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(field).removeClass('is-valid').addClass('is-invalid');
            }

            return isValid;
        }

        // Save profile
        function saveProfile() {
            const form = $('#editProfileForm')[0];

            // Validate form
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            // Validate password fields if changing password
            const newPassword = $('#editNewPassword').val();
            const currentPassword = $('#editCurrentPassword').val();
            const confirmPassword = $('#editConfirmPassword').val();

            if (newPassword && !currentPassword) {
                $('#editCurrentPassword').addClass('is-invalid');
                Swal.fire({
                    title: 'Error',
                    text: 'Debe ingresar su contraseña actual para cambiarla',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (newPassword && newPassword !== confirmPassword) {
                $('#editConfirmPassword').addClass('is-invalid');
                Swal.fire({
                    title: 'Error',
                    text: 'Las contraseñas no coinciden',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Show loading
            const saveBtn = $('.btn-save');
            const originalText = saveBtn.html();
            saveBtn.html('<span class="loading-spinner"></span> Guardando...').prop('disabled', true);

            // Simulate API call
            setTimeout(() => {
                // Get form data
                const firstName = $('#editFirstName').val();
                const lastName = $('#editLastName').val();
                const email = $('#editEmail').val();
                const phone = $('#editPhone').val();

                // Update display values
                $('#displayName').text(`${firstName} ${lastName}`);
                $('#displayEmail').text(email);
                $('#displayPhone').text(phone);

                // Add success animation
                $('#displayName, #displayEmail, #displayPhone').each(function() {
                    $(this).addClass('success-checkmark');
                    setTimeout(() => {
                        $(this).removeClass('success-checkmark');
                    }, 500);
                });

                // Reset button
                saveBtn.html(originalText).prop('disabled', false);

                // Close modal
                $('#editProfileModal').modal('hide');

                // Reset form
                form.classList.remove('was-validated');
                $('.form-control').removeClass('is-valid is-invalid');

                // Clear password fields
                $('#editCurrentPassword, #editNewPassword, #editConfirmPassword').val('');

                // Show success message
                Swal.fire({
                    title: '¡Perfil Actualizado!',
                    text: 'Tus datos han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    timer: 2000,
                    showConfirmButton: false
                });

            }, 1500);
        }

        // Toggle sidebar for mobile
        function toggleSidebar() {
            $('#sidebar').toggleClass('show');
        }

        // Close sidebar when clicking outside on mobile
        $(document).on('click', function(e) {
            if ($(window).width() <= 768) {
                if (!$(e.target).closest('#sidebar, .mobile-menu-toggle').length) {
                    $('#sidebar').removeClass('show');
                }
            }
        });

        // Handle sidebar navigation
        $('.sidebar-nav a').on('click', function(e) {
            e.preventDefault();

            // Remove active class from all links
            $('.sidebar-nav a').removeClass('active');

            // Add active class to clicked link
            $(this).addClass('active');

            // Close sidebar on mobile
            if ($(window).width() <= 768) {
                $('#sidebar').removeClass('show');
            }
        });

        // Handle window resize
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $('#sidebar').removeClass('show');
            }
        });

        // Reset modal when closed
        $('#editProfileModal').on('hidden.bs.modal', function() {
            const form = $('#editProfileForm')[0];
            form.classList.remove('was-validated');
            $('.form-control').removeClass('is-valid is-invalid');

            // Reset to original values
            $('#editFirstName').val('Carlos Alberto');
            $('#editLastName').val('Rodríguez Martínez');
            $('#editEmail').val('carlos.rodriguez@ecorecicla.com');
            $('#editPhone').val('+57 301 234 5678');
            $('#editCurrentPassword, #editNewPassword, #editConfirmPassword').val('');
        });
    </script>
@endsection
