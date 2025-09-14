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
                            <input type="text" class="form-control" id="editFirstName" value="Carlos Alberto"
                                required>
                            <div class="invalid-feedback">
                                Por favor ingrese su nombre.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="editLastName" class="form-label">
                                <i class="fas fa-user"></i>
                                Apellido *
                            </label>
                            <input type="text" class="form-control" id="editLastName" value="Rodríguez Martínez"
                                required>
                            <div class="invalid-feedback">
                                Por favor ingrese su apellido.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="editEmail" class="form-label">
                                <i class="fas fa-envelope"></i>
                                Correo Electrónico *
                            </label>
                            <input type="email" class="form-control" id="editEmail"
                                value="carlos.rodriguez@ecorecicla.com" required>
                            <div class="invalid-feedback">
                                Por favor ingrese un correo electrónico válido.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="editPhone" class="form-label">
                                <i class="fas fa-phone"></i>
                                Teléfono *
                            </label>
                            <input type="tel" class="form-control" id="editPhone" value="+57 301 234 5678" required>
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
                            <input type="password" class="form-control" id="editCurrentPassword"
                                placeholder="Ingrese su contraseña actual">
                            <div class="invalid-feedback">
                                La contraseña actual es requerida para cambiarla.
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="editNewPassword" class="form-label">
                                <i class="fas fa-lock"></i>
                                Nueva Contraseña
                            </label>
                            <input type="password" class="form-control" id="editNewPassword"
                                placeholder="Ingrese su nueva contraseña" minlength="8">
                            <div class="invalid-feedback">
                                La contraseña debe tener al menos 8 caracteres.
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="editConfirmPassword" class="form-label">
                                <i class="fas fa-lock"></i>
                                Confirmar Nueva Contraseña
                            </label>
                            <input type="password" class="form-control" id="editConfirmPassword"
                                placeholder="Confirme su nueva contraseña">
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
