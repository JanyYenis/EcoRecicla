<div class="modal fade" id="viewCollectionModal" tabindex="-1" aria-labelledby="viewCollectionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header view-header">
                <h5 class="modal-title" id="viewCollectionModalLabel">
                    <i class="fas fa-eye"></i>
                    Detalle de Recolección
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
                                <td class="fw-semibold">Cliente:</td>
                                <td id="viewClient">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Recolector:</td>
                                <td id="viewCollector">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Vehículo:</td>
                                <td id="viewVehicle">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Ruta:</td>
                                <td id="viewRoute">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Fecha:</td>
                                <td id="viewDate">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Hora:</td>
                                <td id="viewTime">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Estado:</td>
                                <td id="viewStatus">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-success mb-3">
                            <i class="fas fa-boxes me-2"></i>
                            Materiales Programados
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm detail-table">
                                <thead>
                                    <tr>
                                        <th>Material</th>
                                        <th>Programado</th>
                                        <th>Recolectado</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody id="viewMaterialsTable">
                                    Materials data will be loaded here
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-12" id="viewNotesSection">
                        <h6 class="fw-bold text-warning mb-3">
                            <i class="fas fa-sticky-note me-2"></i>
                            Notas Adicionales
                        </h6>
                        <div class="bg-light p-3 rounded" id="viewNotes">
                            Sin notas adicionales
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
