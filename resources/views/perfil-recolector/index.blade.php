@extends('layouts.index')

@section('css')
    <style>
        /* Info Cards */
        .info-card {
            background: var(--white);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            border: none;
            transition: all 0.3s ease;
            height: 100%;
        }

        .info-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .info-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .info-card-icon.last-collection {
            background: linear-gradient(135deg, var(--blue), #0056b3);
        }

        .info-card-icon.next-collection {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        }

        .info-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
        }

        .info-card-content {
            color: var(--gray-600);
        }

        .info-card-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .info-card-detail:last-child {
            margin-bottom: 0;
        }

        .info-card-detail i {
            width: 16px;
            color: var(--primary-green);
        }

        /* Collections Table */
        .collections-section {
            background: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .collections-header {
            background: var(--gray-100);
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .collections-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Status Badges */
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-pending {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

        .status-in-progress {
            background-color: rgba(0, 123, 255, 0.1);
            color: var(--blue);
            border: 1px solid rgba(0, 123, 255, 0.2);
        }

        .status-completed {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--dark-green);
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        /* Action Button */
        .btn-register {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            color: white;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            transform: translateY(-1px);
            color: white;
        }

        /* Map Section */
        .map-section {
            background: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .map-header {
            background: var(--gray-100);
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .map-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        #map {
            height: 400px;
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            font-size: 1.1rem;
            border: 2px dashed var(--gray-300);
        }

        /* Client Info Section */
        .client-info {
            background: var(--gray-100);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .client-info-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .client-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: var(--gray-600);
        }

        .client-detail:last-child {
            margin-bottom: 0;
        }

        .client-detail i {
            width: 16px;
            color: var(--primary-green);
        }

        /* Materials Table in Modal */
        .materials-table-container {
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            padding: 1rem;
            max-height: 300px;
            overflow-y: auto;
        }

        .materials-table {
            margin-bottom: 0;
        }

        .materials-table thead th {
            background-color: var(--gray-100);
            border: none;
            font-weight: 600;
            color: var(--gray-600);
            padding: 0.75rem;
            font-size: 0.875rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .materials-table tbody td {
            border: none;
            padding: 0.75rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .materials-table tbody tr:last-child td {
            border-bottom: none;
        }

        .btn-add-material-row {
            background: rgba(40, 167, 69, 0.1);
            color: var(--primary-green);
            border: 2px dashed var(--primary-green);
            border-radius: 10px;
            padding: 0.75rem;
            width: 100%;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-add-material-row:hover {
            background: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }

        .btn-remove-row {
            background: rgba(220, 53, 69, 0.1);
            color: var(--red);
            border: none;
            border-radius: 6px;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-remove-row:hover {
            background: var(--red);
            color: white;
        }

        /* Button Variants */
        .btn-save {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
            transform: translateY(-1px);
        }

        .btn-cancel {
            background: var(--gray-200);
            border: none;
            color: var(--gray-600);
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: var(--gray-300);
            color: var(--gray-800);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .info-card {
                margin-bottom: 1rem;
            }

            .btn-register {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }

            .status-badge {
                font-size: 0.65rem;
                padding: 0.3rem 0.6rem;
            }

            .materials-table-container {
                max-height: 200px;
            }
        }
    </style>
@endsection

@section('contenido')
    <!-- Welcome Header -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-hand-wave"></i>
                    Bienvenido, Juan Pérez
                </h1>
                <p class="welcome-subtitle">Aquí tienes un resumen de tus actividades de recolección del día</p>
            </div>
        </div>
    </div>

    <!-- Info Cards Row -->
    <div class="row g-4 mb-4">
        <!-- Last Collection Card -->
        <div class="col-md-6">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon last-collection">
                        <i class="fas fa-clock-rotate-left"></i>
                    </div>
                    <h3 class="info-card-title">Última Recolección</h3>
                </div>
                <div class="info-card-content">
                    <div class="info-card-detail">
                        <i class="fas fa-user"></i>
                        <span><strong>Cliente:</strong> María González</span>
                    </div>
                    <div class="info-card-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><strong>Dirección:</strong> Calle 45 #23-67, Bogotá</span>
                    </div>
                    <div class="info-card-detail">
                        <i class="fas fa-clock"></i>
                        <span><strong>Hora:</strong> 14:30 PM</span>
                    </div>
                    <div class="info-card-detail">
                        <i class="fas fa-recycle"></i>
                        <span><strong>Materiales:</strong> 15 kg Plástico, 8 kg Papel</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Collection Card -->
        <div class="col-md-6">
            <div class="info-card">
                <div class="info-card-header">
                    <div class="info-card-icon next-collection">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="info-card-title">Próxima Recolección</h3>
                </div>
                <div class="info-card-content">
                    <div class="info-card-detail">
                        <i class="fas fa-user"></i>
                        <span><strong>Cliente:</strong> Carlos Rodríguez</span>
                    </div>
                    <div class="info-card-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><strong>Dirección:</strong> Carrera 15 #89-12, Bogotá</span>
                    </div>
                    <div class="info-card-detail">
                        <i class="fas fa-clock"></i>
                        <span><strong>Hora:</strong> 16:00 PM</span>
                    </div>
                    <div class="info-card-detail">
                        <i class="fas fa-info-circle"></i>
                        <span><strong>Estado:</strong> Pendiente</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Collections Table -->
    <div class="collections-section">
        <div class="collections-header">
            <h2 class="collections-title">
                <i class="fas fa-list-check"></i>
                Recolecciones Programadas del Día
            </h2>
        </div>
        <div class="table-responsive">
            <table class="table" id="collectionsTable">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Dirección</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="collectionsTableBody">
                    <!-- Table content will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Map Section -->
    <div class="map-section">
        <div class="map-header">
            <h2 class="map-title">
                <i class="fas fa-route"></i>
                Mapa de la Ruta del Día
            </h2>
        </div>
        <div id="map">
            <div class="text-center">
                <i class="fas fa-map fa-3x mb-3"></i>
                <p class="mb-0">Mapa de rutas se cargará aquí</p>
                <small class="text-muted">Integración pendiente con servicio de mapas</small>
            </div>
        </div>
    </div>
@endsection

@section('modal')
    <!-- Register Collection Modal -->
    <div class="modal fade" id="registerCollectionModal" tabindex="-1" aria-labelledby="registerCollectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerCollectionModalLabel">
                        <i class="fas fa-clipboard-check"></i>
                        Registrar Recolección
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Client Information -->
                    <div class="client-info">
                        <h6 class="client-info-title">
                            <i class="fas fa-user-circle"></i>
                            Información del Cliente
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="client-detail">
                                    <i class="fas fa-user"></i>
                                    <span><strong>Nombre:</strong> <span id="clientName">-</span></span>
                                </div>
                                <div class="client-detail">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span><strong>Dirección:</strong> <span id="clientAddress">-</span></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="client-detail">
                                    <i class="fas fa-phone"></i>
                                    <span><strong>Teléfono:</strong> <span id="clientPhone">-</span></span>
                                </div>
                                <div class="client-detail">
                                    <i class="fas fa-envelope"></i>
                                    <span><strong>Email:</strong> <span id="clientEmail">-</span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Materials Form -->
                    <form id="registerCollectionForm">
                        <input type="hidden" id="collectionId">

                        <div class="mb-3">
                            <label class="form-label">Materiales Recolectados *</label>
                            <div class="materials-table-container">
                                <table class="table materials-table">
                                    <thead>
                                        <tr>
                                            <th width="35%">Material</th>
                                            <th width="25%">Cantidad</th>
                                            <th width="25%">Lista de Precios</th>
                                            <th width="15%">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="materialsTableBody">
                                        <!-- Material rows will be added here -->
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn-add-material-row mt-3" onclick="addMaterialRow()">
                                <i class="fas fa-plus"></i>
                                Agregar Material
                            </button>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="collectionNotes" class="form-label">Observaciones</label>
                                <textarea class="form-control" id="collectionNotes" rows="3" placeholder="Observaciones adicionales sobre la recolección..."></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>
                        Cancelar
                    </button>
                    <button type="button" class="btn btn-save" onclick="saveCollection()">
                        <i class="fas fa-save me-2"></i>
                        Guardar Recolección
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        // Global variables
        let collections = [];
        let materials = [];
        let priceLists = [];
        let clients = [];

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            renderCollectionsTable();

            // Add initial material row
            addMaterialRow();
        });

        // Load sample data
        function loadSampleData() {
            // Sample materials
            materials = [
                { id: 1, name: 'Botellas PET', unit: 'kg' },
                { id: 2, name: 'Vidrio Transparente', unit: 'kg' },
                { id: 3, name: 'Papel Periódico', unit: 'kg' },
                { id: 4, name: 'Latas de Aluminio', unit: 'unidad' },
                { id: 5, name: 'Cartón Corrugado', unit: 'kg' },
                { id: 6, name: 'Plástico HDPE', unit: 'kg' }
            ];

            // Sample price lists
            priceLists = [
                { id: 1, name: 'Lista Enero 2024' },
                { id: 2, name: 'Lista Febrero 2024' },
                { id: 3, name: 'Lista Marzo 2024' }
            ];

            // Sample clients
            clients = [
                {
                    id: 1,
                    name: 'Carlos Rodríguez',
                    address: 'Carrera 15 #89-12, Bogotá',
                    phone: '+57 301 234 5678',
                    email: 'carlos.rodriguez@email.com'
                },
                {
                    id: 2,
                    name: 'Ana Martínez',
                    address: 'Calle 72 #45-23, Bogotá',
                    phone: '+57 302 345 6789',
                    email: 'ana.martinez@email.com'
                },
                {
                    id: 3,
                    name: 'Luis García',
                    address: 'Carrera 30 #67-89, Bogotá',
                    phone: '+57 303 456 7890',
                    email: 'luis.garcia@email.com'
                },
                {
                    id: 4,
                    name: 'Patricia López',
                    address: 'Calle 85 #12-34, Bogotá',
                    phone: '+57 304 567 8901',
                    email: 'patricia.lopez@email.com'
                },
                {
                    id: 5,
                    name: 'Roberto Silva',
                    address: 'Carrera 7 #56-78, Bogotá',
                    phone: '+57 305 678 9012',
                    email: 'roberto.silva@email.com'
                }
            ];

            // Sample collections
            collections = [
                {
                    id: 1,
                    clientId: 1,
                    time: '16:00',
                    status: 'pending'
                },
                {
                    id: 2,
                    clientId: 2,
                    time: '17:30',
                    status: 'pending'
                },
                {
                    id: 3,
                    clientId: 3,
                    time: '18:00',
                    status: 'in-progress'
                },
                {
                    id: 4,
                    clientId: 4,
                    time: '19:15',
                    status: 'pending'
                },
                {
                    id: 5,
                    clientId: 5,
                    time: '20:00',
                    status: 'completed'
                }
            ];
        }

        // Render collections table
        function renderCollectionsTable() {
            const tbody = $('#collectionsTableBody');
            tbody.empty();

            collections.forEach(collection => {
                const client = clients.find(c => c.id === collection.clientId);
                if (!client) return;

                const statusClass = getStatusClass(collection.status);
                const statusText = getStatusText(collection.status);
                const statusIcon = getStatusIcon(collection.status);

                const row = `
                    <tr>
                        <td>
                            <strong>${client.name}</strong>
                        </td>
                        <td>${client.address}</td>
                        <td>
                            <i class="fas fa-clock me-1"></i>
                            ${collection.time}
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </td>
                        <td>
                            ${collection.status !== 'completed' ?
                                `<button type="button" class="btn-register" onclick="openRegisterModal(${collection.id})">
                                    <i class="fas fa-clipboard-check"></i>
                                    Registrar
                                </button>` :
                                '<span class="text-muted">Completada</span>'
                            }
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        }

        // Get status class
        function getStatusClass(status) {
            switch(status) {
                case 'pending': return 'status-pending';
                case 'in-progress': return 'status-in-progress';
                case 'completed': return 'status-completed';
                default: return 'status-pending';
            }
        }

        // Get status text
        function getStatusText(status) {
            switch(status) {
                case 'pending': return 'Pendiente';
                case 'in-progress': return 'En Curso';
                case 'completed': return 'Finalizada';
                default: return 'Pendiente';
            }
        }

        // Get status icon
        function getStatusIcon(status) {
            switch(status) {
                case 'pending': return 'fa-clock';
                case 'in-progress': return 'fa-spinner';
                case 'completed': return 'fa-check-circle';
                default: return 'fa-clock';
            }
        }

        // Open register modal
        function openRegisterModal(collectionId) {
            const collection = collections.find(c => c.id === collectionId);
            const client = clients.find(c => c.id === collection.clientId);

            if (!collection || !client) return;

            // Populate client information
            $('#clientName').text(client.name);
            $('#clientAddress').text(client.address);
            $('#clientPhone').text(client.phone);
            $('#clientEmail').text(client.email);
            $('#collectionId').val(collectionId);

            // Clear materials table and add initial row
            $('#materialsTableBody').empty();
            addMaterialRow();

            // Show modal
            $('#registerCollectionModal').modal('show');
        }

        // Add material row
        function addMaterialRow() {
            const tbody = $('#materialsTableBody');
            const rowIndex = tbody.children().length;

            const materialOptions = materials.map(material =>
                `<option value="${material.id}">${material.name} (${material.unit})</option>`
            ).join('');

            const priceListOptions = priceLists.map(list =>
                `<option value="${list.id}">${list.name}</option>`
            ).join('');

            const row = `
                <tr>
                    <td>
                        <select class="form-select material-select" name="materialId" required>
                            <option value="">Seleccionar material...</option>
                            ${materialOptions}
                        </select>
                    </td>
                    <td>
                        <div class="input-group">
                            <input type="number" class="form-control quantity-input" name="quantity" min="0" step="0.01" placeholder="0.00" required>
                            <span class="input-group-text unit-display">-</span>
                        </div>
                    </td>
                    <td>
                        <select class="form-select pricelist-select" name="priceListId" required>
                            <option value="">Seleccionar lista...</option>
                            ${priceListOptions}
                        </select>
                    </td>
                    <td>
                        <button type="button" class="btn-remove-row" onclick="removeMaterialRow(this)" title="Eliminar fila">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;

            tbody.append(row);

            // Add event listener to update unit display
            tbody.find('tr:last .material-select').on('change', function() {
                const materialId = parseInt($(this).val());
                const material = materials.find(m => m.id === materialId);
                const unitDisplay = $(this).closest('tr').find('.unit-display');

                if (material) {
                    unitDisplay.text(material.unit);
                } else {
                    unitDisplay.text('-');
                }
            });
        }

        // Remove material row
        function removeMaterialRow(button) {
            const row = $(button).closest('tr');
            const tbody = row.closest('tbody');

            // Don't allow removing the last row
            if (tbody.children().length > 1) {
                row.remove();
            } else {
                Swal.fire({
                    title: 'Advertencia',
                    text: 'Debe mantener al menos un material en el registro',
                    icon: 'warning',
                    confirmButtonColor: '#ffc107'
                });
            }
        }

        // Save collection
        function saveCollection() {
            const collectionId = parseInt($('#collectionId').val());
            const notes = $('#collectionNotes').val().trim();

            // Get materials data
            const materials = [];
            $('#materialsTableBody tr').each(function() {
                const materialId = parseInt($(this).find('.material-select').val());
                const quantity = parseFloat($(this).find('.quantity-input').val());
                const priceListId = parseInt($(this).find('.pricelist-select').val());

                if (materialId && quantity > 0 && priceListId) {
                    materials.push({ materialId, quantity, priceListId });
                }
            });

            // Validation
            if (materials.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe agregar al menos un material con cantidad válida',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update collection status
            const collectionIndex = collections.findIndex(c => c.id === collectionId);
            if (collectionIndex !== -1) {
                collections[collectionIndex].status = 'completed';
                collections[collectionIndex].materials = materials;
                collections[collectionIndex].notes = notes;
                collections[collectionIndex].completedAt = new Date().toISOString();
            }

            // Close modal and reset form
            $('#registerCollectionModal').modal('hide');
            $('#registerCollectionForm')[0].reset();
            $('#materialsTableBody').empty();

            // Update table
            renderCollectionsTable();

            // Show success message
            Swal.fire({
                title: '¡Recolección Registrada!',
                text: 'La recolección ha sido registrada exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Toggle sidebar for mobile
        function toggleSidebar() {
            $('#sidebar').toggleClass('show');
        }

        // Close sidebar when clicking outside on mobile
        $(document).on('click', function(e) {
            if ($(window).width() <= 768) {
                if (!$(e.target).closest('#sidebar, .mobile-menu-toggle').length) {
                    $('#sidebar').removeClass('show');
                }
            }
        });

        // Handle sidebar navigation
        $('.sidebar-nav a').on('click', function(e) {
            e.preventDefault();

            // Remove active class from all links
            $('.sidebar-nav a').removeClass('active');

            // Add active class to clicked link
            $(this).addClass('active');

            // Close sidebar on mobile
            if ($(window).width() <= 768) {
                $('#sidebar').removeClass('show');
            }
        });

        // Handle window resize
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $('#sidebar').removeClass('show');
            }
        });

        // Format time
        function formatTime(timeString) {
            const [hours, minutes] = timeString.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour % 12 || 12;
            return `${displayHour}:${minutes} ${ampm}`;
        }

        // Show notification
        function showNotification(message, type = 'info') {
            const alertClass = type === 'success' ? 'alert-success' :
                              type === 'error' ? 'alert-danger' : 'alert-info';

            const notification = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed"
                     style="top: 100px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;

            $('body').append(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                $('.alert').fadeOut();
            }, 3000);
        }
    </script>
@endsection
