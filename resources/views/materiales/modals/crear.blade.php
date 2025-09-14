<!-- Add Material Modal -->
<div class="modal fade" id="addMaterialModal" tabindex="-1" aria-labelledby="addMaterialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMaterialModalLabel">
                    <i class="fas fa-plus-circle"></i>
                    Agregar Nuevo Material
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addMaterialForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="addMaterialName" class="form-label">Nombre del Material *</label>
                            <input type="text" class="form-control" id="addMaterialName"
                                placeholder="Ej: Botellas PET" required>
                        </div>
                        <div class="col-md-6">
                            <label for="addMaterialCategory" class="form-label">Categoría *</label>
                            <select class="form-select" id="addMaterialCategory" required>
                                <option value="">Seleccionar categoría...</option>
                                <option value="plastico">Plástico</option>
                                <option value="vidrio">Vidrio</option>
                                <option value="papel">Papel</option>
                                <option value="metal">Metal</option>
                                <option value="organico">Orgánico</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addMaterialUnit" class="form-label">Unidad de Medida *</label>
                            <select class="form-select" id="addMaterialUnit" required>
                                <option value="">Seleccionar unidad...</option>
                                <option value="kg">Kilogramos (kg)</option>
                                <option value="tonelada">Toneladas (ton)</option>
                                <option value="unidad">Unidades (und)</option>
                                <option value="litro">Litros (L)</option>
                                <option value="metro">Metros (m)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addMaterialStatus" class="form-label">Estado *</label>
                            <select class="form-select" id="addMaterialStatus" required>
                                <option value="">Seleccionar estado...</option>
                                <option value="active">Activo</option>
                                <option value="inactive">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="addMaterialDescription" class="form-label">Descripción</label>
                            <textarea class="form-control" id="addMaterialDescription" rows="3"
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
                <button type="button" class="btn btn-save" onclick="saveMaterial()">
                    <i class="fas fa-save me-2"></i>
                    Guardar Material
                </button>
            </div>
        </div>
    </div>
</div>
