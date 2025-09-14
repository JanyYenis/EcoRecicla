<!-- View Price List Detail Modal -->
<div class="modal fade" id="viewListModal" tabindex="-1" aria-labelledby="viewListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header view-header">
                <h5 class="modal-title" id="viewListModalLabel">
                    <i class="fas fa-eye"></i>
                    Detalle de Lista de Precios
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-12">
                        <h6 class="fw-bold text-primary mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Información General
                        </h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-semibold" width="30%">Nombre de la Lista:</td>
                                <td id="viewListName">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Fecha de Vigencia:</td>
                                <td id="viewListDate">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Estado:</td>
                                <td id="viewListStatus">-</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Total de Materiales:</td>
                                <td id="viewListMaterialCount">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-12">
                        <h6 class="fw-bold text-success mb-3">
                            <i class="fas fa-list me-2"></i>
                            Materiales y Precios
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-striped detail-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Material</th>
                                        <th>Categoría</th>
                                        <th>Unidad</th>
                                        <th>Precio</th>
                                    </tr>
                                </thead>
                                <tbody id="viewMaterialsTable">
                                    <!-- Materials data will be loaded here -->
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
