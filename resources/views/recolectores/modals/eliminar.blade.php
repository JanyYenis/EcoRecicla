<!-- Delete Collector Modal -->
<div class="modal fade" id="deleteCollectorModal" tabindex="-1" aria-labelledby="deleteCollectorModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header delete-header">
                <h5 class="modal-title" id="deleteCollectorModalLabel">
                    <i class="fas fa-exclamation-triangle"></i>
                    Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-user-times fa-4x text-danger mb-3"></i>
                    <h5>¿Está seguro de eliminar este recolector?</h5>
                    <p class="text-muted mb-0">Esta acción no se puede deshacer. Se eliminará toda la información del
                        recolector.</p>
                    <div class="mt-3 p-3 bg-light rounded">
                        <strong id="deleteCollectorName"></strong><br>
                        <small class="text-muted" id="deleteCollectorDocument"></small>
                    </div>
                </div>
                <input type="hidden" id="deleteCollectorId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-confirm-delete" onclick="confirmDeleteCollector()">
                    <i class="fas fa-trash me-2"></i>
                    Eliminar Recolector
                </button>
            </div>
        </div>
    </div>
</div>
