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
        }

        .profile-card-icon.personal {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        }

        .profile-card-icon.work {
            background: linear-gradient(135deg, var(--blue), #0056b3);
        }

        .profile-card-icon.role {
            background: linear-gradient(135deg, var(--orange), #e07b00);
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
            background: linear-gradient(135deg, var(--orange), #e07b00);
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

        /* Route Badge */
        .route-badge {
            background: rgba(0, 123, 255, 0.1);
            color: var(--blue);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0.25rem;
            border: 1px solid rgba(0, 123, 255, 0.2);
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-card {
                padding: 1.5rem;
            }

            .profile-card-title {
                font-size: 1.25rem;
            }

            .profile-info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .profile-info-icon {
                align-self: flex-start;
            }

            .route-badge {
                font-size: 0.75rem;
                padding: 0.4rem 0.8rem;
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
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-user-circle"></i>
                    Mi Perfil
                </h1>
                <p class="welcome-subtitle mb-0">
                    Gestiona tu información personal y datos laborales
                </p>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="row g-4">
        <!-- Personal Data Card -->
        <div class="col-lg-6">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h2 class="profile-card-title">
                        <div class="profile-card-icon personal">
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
                        <div class="profile-info-value" id="displayName">Juan Carlos Pérez González</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Documento de Identidad</div>
                        <div class="profile-info-value" id="displayDocument">1.098.765.432</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Correo Electrónico</div>
                        <div class="profile-info-value" id="displayEmail">juan.perez@ecorecicla.com</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Teléfono</div>
                        <div class="profile-info-value" id="displayPhone">+57 315 987 6543</div>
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

        <!-- Work Data Card -->
        <div class="col-lg-6">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h2 class="profile-card-title">
                        <div class="profile-card-icon work">
                            <i class="fas fa-truck"></i>
                        </div>
                        Datos Laborales
                    </h2>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Vehículo Asignado</div>
                        <div class="profile-info-value">Camión Recolector - Modelo 2022</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-hashtag"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Placa del Vehículo</div>
                        <div class="profile-info-value">ABC-123</div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Rutas Asignadas</div>
                        <div class="profile-info-value">
                            <div class="mt-2">
                                <span class="route-badge">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Zona Norte
                                </span>
                                <span class="route-badge">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Centro Histórico
                                </span>
                                <span class="route-badge">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Barrio La Esperanza
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="profile-info-item">
                    <div class="profile-info-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="profile-info-content">
                        <div class="profile-info-label">Fecha de Ingreso</div>
                        <div class="profile-info-value">15 de Marzo, 2023</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Information Card -->
        <div class="col-12">
            <div class="profile-card">
                <div class="profile-card-header">
                    <h2 class="profile-card-title">
                        <div class="profile-card-icon role">
                            <i class="fas fa-id-badge"></i>
                        </div>
                        Información del Rol
                    </h2>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="role-badge">
                            <i class="fas fa-user-hard-hat"></i>
                            Recolector
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="profile-info-item">
                            <div class="profile-info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Último Acceso</div>
                                <div class="profile-info-value">Hoy, 09:15 AM</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="profile-info-item">
                            <div class="profile-info-icon">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Estado</div>
                                <div class="profile-info-value">Activo</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modal')
    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileModalLabel">
                        <i class="fas fa-user-edit"></i>
                        Editar Perfil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editProfileForm" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editFirstName" class="form-label">
                                    <i class="fas fa-user"></i>
                                    Nombre *
                                </label>
                                <input type="text" class="form-control" id="editFirstName" value="Juan Carlos" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese su nombre.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editLastName" class="form-label">
                                    <i class="fas fa-user"></i>
                                    Apellido *
                                </label>
                                <input type="text" class="form-control" id="editLastName" value="Pérez González" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese su apellido.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editEmail" class="form-label">
                                    <i class="fas fa-envelope"></i>
                                    Correo Electrónico *
                                </label>
                                <input type="email" class="form-control" id="editEmail" value="juan.perez@ecorecicla.com" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese un correo electrónico válido.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editPhone" class="form-label">
                                    <i class="fas fa-phone"></i>
                                    Teléfono *
                                </label>
                                <input type="tel" class="form-control" id="editPhone" value="+57 315 987 6543" required>
                                <div class="invalid-feedback">
                                    Por favor ingrese su número de teléfono.
                                </div>
                            </div>
                            <div class="col-12">
                                <hr class="my-4">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-lock me-2"></i>
                                    Cambiar Contraseña (Opcional)
                                </h6>
                            </div>
                            <div class="col-md-6">
                                <label for="editCurrentPassword" class="form-label">
                                    <i class="fas fa-key"></i>
                                    Contraseña Actual
                                </label>
                                <input type="password" class="form-control" id="editCurrentPassword" placeholder="Ingrese su contraseña actual">
                                <div class="invalid-feedback">
                                    La contraseña actual es requerida para cambiarla.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="editNewPassword" class="form-label">
                                    <i class="fas fa-lock"></i>
                                    Nueva Contraseña
                                </label>
                                <input type="password" class="form-control" id="editNewPassword" placeholder="Ingrese su nueva contraseña" minlength="8">
                                <div class="invalid-feedback">
                                    La contraseña debe tener al menos 8 caracteres.
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="editConfirmPassword" class="form-label">
                                    <i class="fas fa-lock"></i>
                                    Confirmar Nueva Contraseña
                                </label>
                                <input type="password" class="form-control" id="editConfirmPassword" placeholder="Confirme su nueva contraseña">
                                <div class="invalid-feedback">
                                    Las contraseñas no coinciden.
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Cancelar
                    </button>
                    <button type="button" class="btn btn-save" onclick="saveProfile()">
                        <i class="fas fa-save"></i>
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </div>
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
            $('#editFirstName').val('Juan Carlos');
            $('#editLastName').val('Pérez González');
            $('#editEmail').val('juan.perez@ecorecicla.com');
            $('#editPhone').val('+57 315 987 6543');
            $('#editCurrentPassword, #editNewPassword, #editConfirmPassword').val('');
        });
    </script>
@endsection
