<!-- Edit Material Modal -->
<div class="modal fade" id="editMaterialModal" tabindex="-1" aria-labelledby="editMaterialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header edit-header">
                <h5 class="modal-title" id="editMaterialModalLabel">
                    <i class="fas fa-edit"></i>
                    Editar Material
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editMaterialForm">
                    <input type="hidden" id="editMaterialId">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editMaterialName" class="form-label">Nombre del Material *</label>
                            <input type="text" class="form-control" id="editMaterialName"
                                placeholder="Ej: Botellas PET" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editMaterialCategory" class="form-label">Categoría *</label>
                            <select class="form-select" id="editMaterialCategory" required>
                                <option value="">Seleccionar categoría...</option>
                                <option value="plastico">Plástico</option>
                                <option value="vidrio">Vidrio</option>
                                <option value="papel">Papel</option>
                                <option value="metal">Metal</option>
                                <option value="organico">Orgánico</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editMaterialUnit" class="form-label">Unidad de Medida *</label>
                            <select class="form-select" id="editMaterialUnit" required>
                                <option value="">Seleccionar unidad...</option>
                                <option value="kg">Kilogramos (kg)</option>
                                <option value="tonelada">Toneladas (ton)</option>
                                <option value="unidad">Unidades (und)</option>
                                <option value="litro">Litros (L)</option>
                                <option value="metro">Metros (m)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editMaterialStatus" class="form-label">Estado *</label>
                            <select class="form-select" id="editMaterialStatus" required>
                                <option value="">Seleccionar estado...</option>
                                <option value="active">Activo</option>
                                <option value="inactive">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="editMaterialDescription" class="form-label">Descripción</label>
                            <textarea class="form-control" id="editMaterialDescription" rows="3"
                                placeholder="Descripción detallada del material reciclable..."></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-update" onclick="updateMaterial()">
                    <i class="fas fa-sync-alt me-2"></i>
                    Actualizar Material
                </button>
            </div>
        </div>
    </div>
</div>
