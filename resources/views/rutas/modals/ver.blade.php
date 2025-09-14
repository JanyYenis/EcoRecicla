<!-- View Route Detail Modal -->
<div class="modal fade" id="viewRouteModal" tabindex="-1" aria-labelledby="viewRouteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header view-header">
                <h5 class="modal-title" id="viewRouteModalLabel">
                    <i class="fas fa-eye"></i>
                    Detalle de Ruta
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Información General
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-semibold">Nombre:</td>
                                <td id="viewRouteName">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Estado:</td>
                                <td id="viewRouteStatus">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Vehículo:</td>
                                <td id="viewRouteVehicle">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Recolector:</td>
                                <td id="viewRouteCollector">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Días de Operación:</td>
                                <td id="viewRouteDays">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Total Clientes:</td>
                                <td id="viewRouteClientCount">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-success mb-3">
                            <i class="fas fa-users me-2"></i>
                            Clientes Incluidos
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm detail-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nombre del Cliente</th>
                                        <th>Dirección</th>
                                    </tr>
                                </thead>
                                <tbody id="viewClientsTable">
                                    <!-- Clients data will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
