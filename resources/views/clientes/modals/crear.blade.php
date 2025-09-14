<!-- Add Client Modal -->
<div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addClientModalLabel">
                    <i class="fas fa-user-plus"></i>
                    Agregar Nuevo Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addClientForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="addFullName" class="form-label">Nombre Completo *</label>
                            <input type="text" class="form-control" id="addFullName" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addDocument" class="form-label">Documento *</label>
                            <input type="text" class="form-control" id="addDocument" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addPhone" class="form-label">Teléfono *</label>
                            <input type="text" class="form-control" id="addPhone" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addEmail" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="addEmail" required>
                        </div>
                        <div class="col-12">
                            <label for="addAddress" class="form-label">Dirección *</label>
                            <textarea class="form-control" id="addAddress" rows="3" required></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-save" onclick="saveClient()">
                    <i class="fas fa-save me-2"></i>
                    Guardar Cliente
                </button>
            </div>
        </div>
    </div>
</div>
