<!-- Edit Client Modal -->
<div class="modal fade" id="editClientModal" tabindex="-1" aria-labelledby="editClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header edit-header">
                <h5 class="modal-title" id="editClientModalLabel">
                    <i class="fas fa-user-edit"></i>
                    Editar Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editClientForm">
                    <input type="hidden" id="editClientId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editFullName" class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="editFullName" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editDocument" class="form-label">Documento *</label>
                            <input type="text" class="form-control" id="editDocument" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editPhone" class="form-label">Teléfono *</label>
                            <input type="text" class="form-control" id="editPhone" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editEmail" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="editEmail" required>
                        </div>
                        <div class="col-12">
                            <label for="editAddress" class="form-label">Dirección *</label>
                            <textarea class="form-control" id="editAddress" rows="3" required></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-update" onclick="updateClient()">
                    <i class="fas fa-sync-alt me-2"></i>
                    Actualizar Cliente
                </button>
            </div>
        </div>
    </div>
</div>
