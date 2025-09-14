<!-- Edit Route Modal -->
<div class="modal fade" id="editRouteModal" tabindex="-1" aria-labelledby="editRouteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header edit-header">
                <h5 class="modal-title" id="editRouteModalLabel">
                    <i class="fas fa-edit"></i>
                    Editar Ruta
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editRouteForm">
                    <input type="hidden" id="editRouteId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editRouteName" class="form-label">Nombre de la Ruta *</label>
                            <input type="text" class="form-control" id="editRouteName"
                                placeholder="Ej: Ruta Norte - Zona 1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editRouteStatus" class="form-label">Estado *</label>
                            <select class="form-select" id="editRouteStatus" required>
                                <option value="">Seleccionar estado...</option>
                                <option value="active">Activa</option>
                                <option value="inactive">Inactiva</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editRouteVehicle" class="form-label">Vehículo Asignado *</label>
                            <select class="form-select" id="editRouteVehicle" required>
                                <option value="">Seleccionar vehículo...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editRouteCollector" class="form-label">Recolector Responsable *</label>
                            <select class="form-select" id="editRouteCollector" required>
                                <option value="">Seleccionar recolector...</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Días de Operación *</label>
                            <div class="days-container">
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="lunes" id="editDayLunes">
                                    <label class="form-check-label" for="editDayLunes">Lunes</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="martes" id="editDayMartes">
                                    <label class="form-check-label" for="editDayMartes">Martes</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="miercoles"
                                        id="editDayMiercoles">
                                    <label class="form-check-label" for="editDayMiercoles">Miércoles</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="jueves" id="editDayJueves">
                                    <label class="form-check-label" for="editDayJueves">Jueves</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="viernes" id="editDayViernes">
                                    <label class="form-check-label" for="editDayViernes">Viernes</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="sabado" id="editDaySabado">
                                    <label class="form-check-label" for="editDaySabado">Sábado</label>
                                </div>
                                <div class="form-check day-checkbox">
                                    <input class="form-check-input" type="checkbox" value="domingo" id="editDayDomingo">
                                    <label class="form-check-label" for="editDayDomingo">Domingo</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Clientes Incluidos *</label>
                            <div class="clients-container" id="editClientsContainer">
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
                <button type="button" class="btn btn-update" onclick="updateRoute()">
                    <i class="fas fa-sync-alt me-2"></i>
                    Actualizar Ruta
                </button>
            </div>
        </div>
    </div>
</div>
