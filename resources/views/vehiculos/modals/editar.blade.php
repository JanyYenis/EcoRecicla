<div class="modal fade" id="editVehicleModal" tabindex="-1" aria-labelledby="editVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header edit-header">
                <h5 class="modal-title" id="editVehicleModalLabel">
                    <i class="fas fa-edit"></i>
                    Editar Vehículo
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editVehicleForm">
                    <input type="hidden" id="editVehicleId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editPlate" class="form-label">Placa *</label>
                            <input type="text" class="form-control" id="editPlate" placeholder="ABC-123"
                                style="text-transform: uppercase;" required>
                            <div class="form-text">Formato: ABC-123 o ABC123</div>
                        </div>
                        <div class="col-md-6">
                            <label for="editType" class="form-label">Tipo de Vehículo *</label>
                            <select class="form-select" id="editType" required>
                                <option value="">Seleccionar tipo...</option>
                                <option value="camion">Camión</option>
                                <option value="furgoneta">Furgoneta</option>
                                <option value="moto">Motocicleta</option>
                                <option value="triciclo">Triciclo</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editCapacity" class="form-label">Capacidad de Carga *</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="editCapacity" min="1"
                                    max="50000" step="1" required>
                                <select class="form-select" id="editCapacityUnit" style="max-width: 100px;">
                                    <option value="kg">kg</option>
                                    <option value="ton">ton</option>
                                </select>
                            </div>
                            <div class="form-text">Ingrese la capacidad máxima de carga</div>
                        </div>
                        <div class="col-md-6">
                            <label for="editStatus" class="form-label">Estado *</label>
                            <select class="form-select" id="editStatus" required>
                                <option value="">Seleccionar estado...</option>
                                <option value="active">Activo</option>
                                <option value="inactive">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="editCollector" class="form-label">Recolector Asignado</label>
                            <select class="form-select" id="editCollector">
                                <option value="">Sin recolector asignado</option>
                            </select>
                            <div class="form-text">Opcional: Selecciona un recolector para asignar al vehículo</div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-update" onclick="updateVehicle()">
                    <i class="fas fa-sync-alt me-2"></i>
                    Actualizar Vehículo
                </button>
            </div>
        </div>
    </div>
</div>
