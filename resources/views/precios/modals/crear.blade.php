<!-- Add Price List Modal -->
<div class="modal fade" id="addListModal" tabindex="-1" aria-labelledby="addListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addListModalLabel">
                    <i class="fas fa-plus-circle"></i>
                    Agregar Nueva Lista de Precios
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addListForm">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="addListName" class="form-label">Nombre de la Lista *</label>
                            <input type="text" class="form-control" id="addListName"
                                placeholder="Ej: Lista de Precios Enero 2024" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addListDate" class="form-label">Fecha de Vigencia *</label>
                            <input type="date" class="form-control" id="addListDate" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Materiales Incluidos *</label>
                        <div class="materials-table-container">
                            <table class="table materials-table">
                                <thead>
                                    <tr>
                                        <th width="50%">Material</th>
                                        <th width="35%">Precio por Unidad</th>
                                        <th width="15%">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="addMaterialsTableBody">
                                    <!-- Material rows will be added here -->
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn-add-material-row mt-3" onclick="addMaterialRow('add')">
                            <i class="fas fa-plus"></i>
                            Agregar Material
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-save" onclick="savePriceList()">
                    <i class="fas fa-save me-2"></i>
                    Guardar Lista
                </button>
            </div>
        </div>
    </div>
</div>
