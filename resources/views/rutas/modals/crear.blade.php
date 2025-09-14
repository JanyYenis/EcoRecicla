<!-- Add Route Modal -->
<div class="modal fade" id="addRouteModal" tabindex="-1" aria-labelledby="addRouteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRouteModalLabel">
                    <i class="fas fa-plus-circle"></i>
                    Agregar Nueva Ruta
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addRouteForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="addRouteName" class="form-label">Nombre de la Ruta *</label>
                            <input type="text" class="form-control" id="addRouteName"
                                placeholder="Ej: Ruta Norte - Zona 1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addRouteStatus" class="form-label">Estado *</label>
                            <select class="form-select" id="addRouteStatus" required>
                                <option value="">Seleccionar estado...</option>
                                <option value="active">Activa</option>
                                <option value="inactive">Inactiva</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addRouteVehicle" class="form-label">Vehículo Asignado *</label>
                            <select class="form-select" id="addRouteVehicle" required>
                                <option value="">Seleccionar vehículo...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addRouteCollector" class="form-label">Recolector Responsable *</label>
                            <select class="form-select" id="addRouteCollector" required>
                                <option value="">Seleccionar recolector...</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Días de Operación *</label>
                            <div class="days-container">
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="lunes" id="addDayLunes">
                                    <label class="form-check-label" for="addDayLunes">Lunes</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="martes" id="addDayMartes">
                                    <label class="form-check-label" for="addDayMartes">Martes</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="miercoles"
                                        id="addDayMiercoles">
                                    <label class="form-check-label" for="addDayMiercoles">Miércoles</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="jueves" id="addDayJueves">
                                    <label class="form-check-label" for="addDayJueves">Jueves</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="viernes" id="addDayViernes">
                                    <label class="form-check-label" for="addDayViernes">Viernes</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="sabado" id="addDaySabado">
                                    <label class="form-check-label" for="addDaySabado">Sábado</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="domingo" id="addDayDomingo">
                                    <label class="form-check-label" for="addDayDomingo">Domingo</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Clientes Incluidos *</label>
                            <div class="clients-container" id="addClientsContainer">
                                <!-- Clients checkboxes will be loaded here -->
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-save" onclick="saveRoute()">
                    <i class="fas fa-save me-2"></i>
                    Guardar Ruta
                </button>
            </div>
        </div>
    </div>
</div>
