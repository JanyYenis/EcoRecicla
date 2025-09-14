<div class="modal fade" id="addVehicleModal" tabindex="-1" aria-labelledby="addVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addVehicleModalLabel">
                    <i class="fas fa-truck-pickup"></i>
                    Agregar Nuevo Vehículo
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addVehicleForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="addPlate" class="form-label">Placa *</label>
                            <input type="text" class="form-control" id="addPlate" placeholder="ABC-123"
                                style="text-transform: uppercase;" required>
                            <div class="form-text">Formato: ABC-123 o ABC123</div>
                        </div>
                        <div class="col-md-6">
                            <label for="addType" class="form-label">Tipo de Vehículo *</label>
                            <select class="form-select" id="addType" required>
                                <option value="">Seleccionar tipo...</option>
                                <option value="camion">Camión</option>
                                <option value="furgoneta">Furgoneta</option>
                                <option value="moto">Motocicleta</option>
                                <option value="triciclo">Triciclo</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addCapacity" class="form-label">Capacidad de Carga *</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="addCapacity" min="1"
                                    max="50000" step="1" required>
                                <select class="form-select" id="addCapacityUnit" style="max-width: 100px;">
                                    <option value="kg">kg</option>
                                    <option value="ton">ton</option>
                                </select>
                            </div>
                            <div class="form-text">Ingrese la capacidad máxima de carga</div>
                        </div>
                        <div class="col-md-6">
                            <label for="addStatus" class="form-label">Estado *</label>
                            <select class="form-select" id="addStatus" required>
                                <option value="">Seleccionar estado...</option>
                                <option value="active">Activo</option>
                                <option value="inactive">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="addCollector" class="form-label">Recolector Asignado</label>
                            <select class="form-select" id="addCollector">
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
                <button type="button" class="btn btn-save" onclick="saveVehicle()">
                    <i class="fas fa-save me-2"></i>
                    Guardar Vehículo
                </button>
            </div>
        </div>
    </div>
</div>
