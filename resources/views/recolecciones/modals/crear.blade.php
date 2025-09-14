<div class="modal fade" id="addCollectionModal" tabindex="-1" aria-labelledby="addCollectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCollectionModalLabel">
                    <i class="fas fa-calendar-plus"></i>
                    Programar Nueva Recolección
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addCollectionForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="addClient" class="form-label">Cliente *</label>
                            <select class="form-select" id="addClient" required>
                                <option value="">Seleccionar cliente...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addCollector" class="form-label">Recolector *</label>
                            <select class="form-select" id="addCollector" required>
                                <option value="">Seleccionar recolector...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addVehicle" class="form-label">Vehículo *</label>
                            <select class="form-select" id="addVehicle" required>
                                <option value="">Seleccionar vehículo...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addRoute" class="form-label">Ruta *</label>
                            <select class="form-select" id="addRoute" required>
                                <option value="">Seleccionar ruta...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addDate" class="form-label">Fecha Programada *</label>
                            <input type="date" class="form-control" id="addDate" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addTime" class="form-label">Hora Programada *</label>
                            <input type="time" class="form-control" id="addTime" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Materiales a Recolectar *</label>
                            <div class="materials-container" id="addMaterials">
                                Materials checkboxes will be loaded here
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="addNotes" class="form-label">Notas Adicionales</label>
                            <textarea class="form-control" id="addNotes" rows="3"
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
                <button type="button" class="btn btn-save" onclick="saveCollection()">
                    <i class="fas fa-save me-2"></i>
                    Programar Recolección
                </button>
            </div>
        </div>
    </div>
</div>
