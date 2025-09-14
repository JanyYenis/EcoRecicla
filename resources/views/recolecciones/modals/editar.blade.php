<div class="modal fade" id="editCollectionModal" tabindex="-1" aria-labelledby="editCollectionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header edit-header">
                <h5 class="modal-title" id="editCollectionModalLabel">
                    <i class="fas fa-edit"></i>
                    Editar Recolección
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editCollectionForm">
                    <input type="hidden" id="editCollectionId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editClient" class="form-label">Cliente *</label>
                            <select class="form-select" id="editClient" required>
                                <option value="">Seleccionar cliente...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editCollector" class="form-label">Recolector *</label>
                            <select class="form-select" id="editCollector" required>
                                <option value="">Seleccionar recolector...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editVehicle" class="form-label">Vehículo *</label>
                            <select class="form-select" id="editVehicle" required>
                                <option value="">Seleccionar vehículo...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editRoute" class="form-label">Ruta *</label>
                            <select class="form-select" id="editRoute" required>
                                <option value="">Seleccionar ruta...</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="editDate" class="form-label">Fecha Programada *</label>
                            <input type="date" class="form-control" id="editDate" required>
                        </div>
                        <div class="col-md-4">
                            <label for="editTime" class="form-label">Hora Programada *</label>
                            <input type="time" class="form-control" id="editTime" required>
                        </div>
                        <div class="col-md-4">
                            <label for="editStatus" class="form-label">Estado *</label>
                            <select class="form-select" id="editStatus" required>
                                <option value="programada">Programada</option>
                                <option value="en-curso">En Curso</option>
                                <option value="finalizada">Finalizada</option>
                                <option value="cancelada">Cancelada</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Materiales a Recolectar *</label>
                            <div class="materials-container" id="editMaterials">
                                Materials checkboxes will be loaded here
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="editNotes" class="form-label">Notas Adicionales</label>
                            <textarea class="form-control" id="editNotes" rows="3"
                                placeholder="Instrucciones especiales, observaciones, etc."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-update" onclick="updateCollection()">
                    <i class="fas fa-sync-alt me-2"></i>
                    Actualizar Recolección
                </button>
            </div>
        </div>
    </div>
</div>
