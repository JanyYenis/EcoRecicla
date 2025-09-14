@extends('layouts.index')

@section('css')
    <style>
        .status-programada {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
            border: 1px solid rgba(108, 117, 125, 0.2);
        }

        .status-en-curso {
            background-color: rgba(255, 193, 7, 0.1);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.2);
        }

        .status-finalizada {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--dark-green);
            border: 1px solid rgba(40, 167, 69, 0.2);
        }

        .status-cancelada {
            background-color: rgba(220, 53, 69, 0.1);
            color: #721c24;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        /* Materials Checkboxes */
        .materials-container {
            max-height: 200px;
            overflow-y: auto;
            border: 2px solid var(--gray-300);
            border-radius: 10px;
            padding: 1rem;
        }

        .form-check {
            margin-bottom: 0.5rem;
        }

        .form-check-input:checked {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-truck"></i>
                    Gestión de Recolecciones
                </h1>
                <p class="welcome-subtitle mb-0">
                    Programa, gestiona y supervisa todas las recolecciones de materiales reciclables
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" type="button" class="action-btn me-2" data-bs-toggle="modal" data-bs-target="#addCollectionModal">
                    <i class="fas fa-plus"></i>
                    Programar Recolección
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card stats-programadas">
                <h3 class="stats-number" id="totalProgramadas">0</h3>
                <p class="stats-label">Programadas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-en-curso">
                <h3 class="stats-number" id="totalEnCurso">0</h3>
                <p class="stats-label">En Curso</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-finalizadas">
                <h3 class="stats-number" id="totalFinalizadas">0</h3>
                <p class="stats-label">Finalizadas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-total">
                <h3 class="stats-number" id="totalRecolecciones">0</h3>
                <p class="stats-label">Total Recolecciones</p>
            </div>
        </div>
    </div>

    <div class="search-container">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control search-input border-start-0" placeholder="Buscar por cliente, recolector o ruta..." id="searchInput">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="programada">Programadas</option>
                    <option value="en-curso">En Curso</option>
                    <option value="finalizada">Finalizadas</option>
                    <option value="cancelada">Canceladas</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" id="dateFilter" title="Filtrar por fecha">
            </div>
            <div class="col-md-2">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    <span id="collectionCount">0</span> encontradas
                </div>
            </div>
        </div>
    </div>

    <div class="main-card">
        <div class="card-header-custom">
            <h5 class="card-title">
                <i class="fas fa-list me-2"></i>
                Lista de Recolecciones
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped" id="collectionsTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="20%">Cliente</th>
                            <th width="15%">Recolector</th>
                            <th width="15%">Vehículo</th>
                            <th width="15%">Ruta</th>
                            <th width="12%">Fecha Programada</th>
                            <th width="10%">Estado</th>
                            <th width="8%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="collectionsTableBody">
                    </tbody>
                </table>
            </div>

            <div class="empty-state d-none" id="emptyState">
                <i class="fas fa-truck"></i>
                <h5>No hay recolecciones registradas</h5>
                <p class="mb-0">Comienza programando tu primera recolección</p>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Mostrando <span id="showingFrom">0</span> a <span id="showingTo">0</span> de <span id="totalRecords">0</span> registros
        </div>
        <nav>
            <ul class="pagination" id="pagination">
            </ul>
        </nav>
    </div>
@endsection

@section('modal')
    @component('recolecciones.modals.crear')
    @endcomponent
    @component('recolecciones.modals.editar')
    @endcomponent
    @component('recolecciones.modals.ver')
    @endcomponent
    @component('recolecciones.modals.eliminar')
    @endcomponent
@endsection

@section('js')
    <script>
        // Global variables
        let collections = [];
        let filteredCollections = [];
        let currentPage = 1;
        const itemsPerPage = 10;
        let nextId = 1;

        // Sample data
        let clients = [];
        let collectors = [];
        let vehicles = [];
        let routes = [];
        let materials = [];

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            loadSelectOptions();
            renderCollectionsTable();
            updateStats();
        });

        // Load sample data
        function loadSampleData() {
            // Sample clients
            clients = [
                { id: 1, name: 'María Elena González Rodríguez' },
                { id: 2, name: 'Carlos Alberto Martínez López' },
                { id: 3, name: 'Ana Sofía Ramírez Torres' },
                { id: 4, name: 'Luis Fernando Herrera Castro' },
                { id: 5, name: 'Patricia Isabel Moreno Díaz' },
                { id: 6, name: 'Roberto Carlos Jiménez Vargas' }
            ];

            // Sample collectors
            collectors = [
                { id: 1, name: 'Juan Carlos Pérez' },
                { id: 2, name: 'María José García' },
                { id: 3, name: 'Andrés Felipe López' },
                { id: 4, name: 'Carmen Rosa Díaz' },
                { id: 5, name: 'Luis Alberto Torres' }
            ];

            // Sample vehicles
            vehicles = [
                { id: 1, name: 'Camión ECO-001', plate: 'ABC-123' },
                { id: 2, name: 'Camión ECO-002', plate: 'DEF-456' },
                { id: 3, name: 'Camión ECO-003', plate: 'GHI-789' },
                { id: 4, name: 'Furgón ECO-004', plate: 'JKL-012' }
            ];

            // Sample routes
            routes = [
                { id: 1, name: 'Ruta Norte - Zona 1' },
                { id: 2, name: 'Ruta Sur - Zona 2' },
                { id: 3, name: 'Ruta Centro - Zona 3' },
                { id: 4, name: 'Ruta Este - Zona 4' },
                { id: 5, name: 'Ruta Oeste - Zona 5' }
            ];

            // Sample materials
            materials = [
                { id: 1, name: 'Papel y Cartón' },
                { id: 2, name: 'Plástico PET' },
                { id: 3, name: 'Vidrio' },
                { id: 4, name: 'Metal y Aluminio' },
                { id: 5, name: 'Residuos Orgánicos' },
                { id: 6, name: 'Electrónicos' },
                { id: 7, name: 'Textiles' },
                { id: 8, name: 'Baterías' }
            ];

            // Sample collections
            collections = [
                {
                    id: 1,
                    clientId: 1,
                    collectorId: 1,
                    vehicleId: 1,
                    routeId: 1,
                    date: '2024-01-20',
                    time: '08:00',
                    status: 'programada',
                    materials: [1, 2, 3],
                    notes: 'Recolección en horario matutino. Cliente prefiere contenedores separados.',
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    clientId: 2,
                    collectorId: 2,
                    vehicleId: 2,
                    routeId: 2,
                    date: '2024-01-21',
                    time: '10:30',
                    status: 'en-curso',
                    materials: [1, 4, 5],
                    notes: 'Acceso por puerta trasera del edificio.',
                    createdAt: '2024-01-14'
                },
                {
                    id: 3,
                    clientId: 3,
                    collectorId: 3,
                    vehicleId: 3,
                    routeId: 3,
                    date: '2024-01-19',
                    time: '14:00',
                    status: 'finalizada',
                    materials: [2, 3, 6],
                    notes: 'Recolección completada sin inconvenientes.',
                    createdAt: '2024-01-12'
                },
                {
                    id: 4,
                    clientId: 4,
                    collectorId: 4,
                    vehicleId: 4,
                    routeId: 4,
                    date: '2024-01-22',
                    time: '09:15',
                    status: 'programada',
                    materials: [1, 2, 3, 4],
                    notes: 'Gran volumen de materiales. Coordinar con portería.',
                    createdAt: '2024-01-13'
                },
                {
                    id: 5,
                    clientId: 5,
                    collectorId: 5,
                    vehicleId: 1,
                    routeId: 5,
                    date: '2024-01-18',
                    time: '16:45',
                    status: 'finalizada',
                    materials: [5, 7, 8],
                    notes: 'Incluye residuos especiales. Manejo cuidadoso requerido.',
                    createdAt: '2024-01-11'
                },
                {
                    id: 6,
                    clientId: 6,
                    collectorId: 1,
                    vehicleId: 2,
                    routeId: 1,
                    date: '2024-01-23',
                    time: '11:00',
                    status: 'en-curso',
                    materials: [1, 3, 4, 6],
                    notes: 'Cliente nuevo. Verificar ubicación exacta.',
                    createdAt: '2024-01-16'
                }
            ];

            nextId = Math.max(...collections.map(c => c.id)) + 1;
            filteredCollections = [...collections];
        }

        // Setup event listeners
        function setupEventListeners() {
            $('#searchInput').on('input', function() {
                filterCollections();
            });

            $('#statusFilter').on('change', function() {
                filterCollections();
            });

            $('#dateFilter').on('change', function() {
                filterCollections();
            });

            // Form validation
            $('#addCollectionForm').on('submit', function(e) {
                e.preventDefault();
                saveCollection();
            });

            $('#editCollectionForm').on('submit', function(e) {
                e.preventDefault();
                updateCollection();
            });

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            $('#addDate, #editDate').attr('min', today);
        }

        // Load select options
        function loadSelectOptions() {
            // Load clients
            const clientSelects = ['#addClient', '#editClient'];
            clientSelects.forEach(selector => {
                const select = $(selector);
                select.find('option:not(:first)').remove();
                clients.forEach(client => {
                    select.append(`<option value="${client.id}">${client.name}</option>`);
                });
            });

            // Load collectors
            const collectorSelects = ['#addCollector', '#editCollector'];
            collectorSelects.forEach(selector => {
                const select = $(selector);
                select.find('option:not(:first)').remove();
                collectors.forEach(collector => {
                    select.append(`<option value="${collector.id}">${collector.name}</option>`);
                });
            });

            // Load vehicles
            const vehicleSelects = ['#addVehicle', '#editVehicle'];
            vehicleSelects.forEach(selector => {
                const select = $(selector);
                select.find('option:not(:first)').remove();
                vehicles.forEach(vehicle => {
                    select.append(`<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate})</option>`);
                });
            });

            // Load routes
            const routeSelects = ['#addRoute', '#editRoute'];
            routeSelects.forEach(selector => {
                const select = $(selector);
                select.find('option:not(:first)').remove();
                routes.forEach(route => {
                    select.append(`<option value="${route.id}">${route.name}</option>`);
                });
            });

            // Load materials
            const materialContainers = ['#addMaterials', '#editMaterials'];
            materialContainers.forEach(selector => {
                const container = $(selector);
                container.empty();
                materials.forEach(material => {
                    container.append(`
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="${material.id}" id="${selector.replace('#', '')}Material${material.id}">
                            <label class="form-check-label" for="${selector.replace('#', '')}Material${material.id}">
                                ${material.name}
                            </label>
                        </div>
                    `);
                });
            });
        }

        // Filter collections
        function filterCollections() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const dateFilter = $('#dateFilter').val();

            filteredCollections = collections.filter(collection => {
                const client = clients.find(c => c.id === collection.clientId);
                const collector = collectors.find(c => c.id === collection.collectorId);
                const route = routes.find(r => r.id === collection.routeId);

                const matchesSearch = client.name.toLowerCase().includes(searchTerm) ||
                                    collector.name.toLowerCase().includes(searchTerm) ||
                                    route.name.toLowerCase().includes(searchTerm);

                const matchesStatus = !statusFilter || collection.status === statusFilter;
                const matchesDate = !dateFilter || collection.date === dateFilter;

                return matchesSearch && matchesStatus && matchesDate;
            });

            currentPage = 1;
            renderCollectionsTable();
        }

        // Render collections table
        function renderCollectionsTable() {
            const tbody = $('#collectionsTableBody');
            const emptyState = $('#emptyState');

            if (filteredCollections.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                $('#collectionCount').text('0');
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredCollections.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredCollections.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((collection, index) => {
                const client = clients.find(c => c.id === collection.clientId);
                const collector = collectors.find(c => c.id === collection.collectorId);
                const vehicle = vehicles.find(v => v.id === collection.vehicleId);
                const route = routes.find(r => r.id === collection.routeId);

                const statusClass = getStatusClass(collection.status);
                const statusText = getStatusText(collection.status);
                const statusIcon = getStatusIcon(collection.status);

                const row = `
                    <tr>
                        <td>${startIndex + index + 1}</td>
                        <td>
                            <div class="fw-semibold">${client.name}</div>
                            <small class="text-muted">ID: ${client.id}</small>
                        </td>
                        <td>
                            <div class="fw-medium">${collector.name}</div>
                        </td>
                        <td>
                            <div class="fw-medium">${vehicle.name}</div>
                            <small class="text-muted">${vehicle.plate}</small>
                        </td>
                        <td>
                            <span class="text-muted">${route.name}</span>
                        </td>
                        <td>
                            <div class="fw-medium">${formatDate(collection.date)}</div>
                            <small class="text-muted">${collection.time}</small>
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex">
                                <button type="button" class="btn-action btn-view" onclick="viewCollection(${collection.id})" title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn-action btn-edit" onclick="editCollection(${collection.id})" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="deleteCollection(${collection.id})" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });

            // Update pagination info
            updatePaginationInfo(startIndex + 1, endIndex, totalItems);
            renderPagination(totalPages);
            $('#collectionCount').text(totalItems);
        }

        // Get status class
        function getStatusClass(status) {
            const classes = {
                'programada': 'status-programada',
                'en-curso': 'status-en-curso',
                'finalizada': 'status-finalizada',
                'cancelada': 'status-cancelada'
            };
            return classes[status] || 'status-programada';
        }

        // Get status text
        function getStatusText(status) {
            const texts = {
                'programada': 'Programada',
                'en-curso': 'En Curso',
                'finalizada': 'Finalizada',
                'cancelada': 'Cancelada'
            };
            return texts[status] || 'Desconocido';
        }

        // Get status icon
        function getStatusIcon(status) {
            const icons = {
                'programada': 'fa-clock',
                'en-curso': 'fa-truck-moving',
                'finalizada': 'fa-check-circle',
                'cancelada': 'fa-times-circle'
            };
            return icons[status] || 'fa-question-circle';
        }

        // Update pagination info
        function updatePaginationInfo(from, to, total) {
            $('#showingFrom').text(from);
            $('#showingTo').text(to);
            $('#totalRecords').text(total);
        }

        // Render pagination
        function renderPagination(totalPages) {
            const pagination = $('#pagination');
            pagination.empty();

            if (totalPages <= 1) return;

            // Previous button
            const prevDisabled = currentPage === 1 ? 'disabled' : '';
            pagination.append(`
                <li class="page-item ${prevDisabled}">
                    <a class="page-link" href="#" onclick="changePage(${currentPage - 1})">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
            `);

            // Page numbers
            const startPage = Math.max(1, currentPage - 2);
            const endPage = Math.min(totalPages, currentPage + 2);

            for (let i = startPage; i <= endPage; i++) {
                const active = i === currentPage ? 'active' : '';
                pagination.append(`
                    <li class="page-item ${active}">
                        <a class="page-link" href="#" onclick="changePage(${i})">${i}</a>
                    </li>
                `);
            }

            // Next button
            const nextDisabled = currentPage === totalPages ? 'disabled' : '';
            pagination.append(`
                <li class="page-item ${nextDisabled}">
                    <a class="page-link" href="#" onclick="changePage(${currentPage + 1})">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            `);
        }

        // Change page
        function changePage(page) {
            const totalPages = Math.ceil(filteredCollections.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderCollectionsTable();
        }

        // Update stats
        function updateStats() {
            const programadas = collections.filter(c => c.status === 'programada').length;
            const enCurso = collections.filter(c => c.status === 'en-curso').length;
            const finalizadas = collections.filter(c => c.status === 'finalizada').length;
            const total = collections.length;

            // Animate counters
            animateCounter('#totalProgramadas', programadas);
            animateCounter('#totalEnCurso', enCurso);
            animateCounter('#totalFinalizadas', finalizadas);
            animateCounter('#totalRecolecciones', total);
        }

        // Animate counter
        function animateCounter(element, target) {
            const $element = $(element);
            const duration = 1500;
            const steps = 30;
            const increment = target / steps;
            let current = 0;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                $element.text(Math.floor(current));
            }, duration / steps);
        }

        // Save collection
        function saveCollection() {
            const clientId = parseInt($('#addClient').val());
            const collectorId = parseInt($('#addCollector').val());
            const vehicleId = parseInt($('#addVehicle').val());
            const routeId = parseInt($('#addRoute').val());
            const date = $('#addDate').val();
            const time = $('#addTime').val();
            const notes = $('#addNotes').val().trim();

            // Get selected materials
            const selectedMaterials = [];
            $('#addMaterials input[type="checkbox"]:checked').each(function() {
                selectedMaterials.push(parseInt($(this).val()));
            });

            // Validation
            if (!clientId || !collectorId || !vehicleId || !routeId || !date || !time) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (selectedMaterials.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe seleccionar al menos un material para recolectar',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Create new collection
            const newCollection = {
                id: nextId++,
                clientId: clientId,
                collectorId: collectorId,
                vehicleId: vehicleId,
                routeId: routeId,
                date: date,
                time: time,
                status: 'programada',
                materials: selectedMaterials,
                notes: notes,
                createdAt: new Date().toISOString().split('T')[0]
            };

            collections.push(newCollection);
            filteredCollections = [...collections];

            // Close modal and reset form
            $('#addCollectionModal').modal('hide');
            $('#addCollectionForm')[0].reset();
            $('#addMaterials input[type="checkbox"]').prop('checked', false);

            // Update table and stats
            renderCollectionsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Recolección Programada!',
                text: 'La recolección ha sido programada exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Edit collection
        function editCollection(collectionId) {
            const collection = collections.find(c => c.id === collectionId);
            if (!collection) return;

            // Populate form
            $('#editCollectionId').val(collection.id);
            $('#editClient').val(collection.clientId);
            $('#editCollector').val(collection.collectorId);
            $('#editVehicle').val(collection.vehicleId);
            $('#editRoute').val(collection.routeId);
            $('#editDate').val(collection.date);
            $('#editTime').val(collection.time);
            $('#editStatus').val(collection.status);
            $('#editNotes').val(collection.notes);

            // Check selected materials
            $('#editMaterials input[type="checkbox"]').prop('checked', false);
            collection.materials.forEach(materialId => {
                $(`#editMaterialsMaterial${materialId}`).prop('checked', true);
            });

            // Show modal
            $('#editCollectionModal').modal('show');
        }

        // Update collection
        function updateCollection() {
            const collectionId = parseInt($('#editCollectionId').val());
            const clientId = parseInt($('#editClient').val());
            const collectorId = parseInt($('#editCollector').val());
            const vehicleId = parseInt($('#editVehicle').val());
            const routeId = parseInt($('#editRoute').val());
            const date = $('#editDate').val();
            const time = $('#editTime').val();
            const status = $('#editStatus').val();
            const notes = $('#editNotes').val().trim();

            // Get selected materials
            const selectedMaterials = [];
            $('#editMaterials input[type="checkbox"]:checked').each(function() {
                selectedMaterials.push(parseInt($(this).val()));
            });

            // Validation
            if (!clientId || !collectorId || !vehicleId || !routeId || !date || !time || !status) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (selectedMaterials.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe seleccionar al menos un material para recolectar',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update collection
            const collectionIndex = collections.findIndex(c => c.id === collectionId);
            if (collectionIndex !== -1) {
                collections[collectionIndex] = {
                    ...collections[collectionIndex],
                    clientId: clientId,
                    collectorId: collectorId,
                    vehicleId: vehicleId,
                    routeId: routeId,
                    date: date,
                    time: time,
                    status: status,
                    materials: selectedMaterials,
                    notes: notes
                };

                filteredCollections = [...collections];

                // Close modal and reset form
                $('#editCollectionModal').modal('hide');
                $('#editCollectionForm')[0].reset();

                // Update table and stats
                renderCollectionsTable();
                updateStats();

                // Show success message
                Swal.fire({
                    title: '¡Recolección Actualizada!',
                    text: 'Los datos de la recolección han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#007bff',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // View collection
        function viewCollection(collectionId) {
            const collection = collections.find(c => c.id === collectionId);
            if (!collection) return;

            const client = clients.find(c => c.id === collection.clientId);
            const collector = collectors.find(c => c.id === collection.collectorId);
            const vehicle = vehicles.find(v => v.id === collection.vehicleId);
            const route = routes.find(r => r.id === collection.routeId);

            // Populate view modal
            $('#viewClient').text(client.name);
            $('#viewCollector').text(collector.name);
            $('#viewVehicle').text(`${vehicle.name} (${vehicle.plate})`);
            $('#viewRoute').text(route.name);
            $('#viewDate').text(formatDate(collection.date));
            $('#viewTime').text(collection.time);

            const statusClass = getStatusClass(collection.status);
            const statusText = getStatusText(collection.status);
            const statusIcon = getStatusIcon(collection.status);
            $('#viewStatus').html(`<span class="status-badge ${statusClass}"><i class="fas ${statusIcon}"></i> ${statusText}</span>`);

            // Load materials table
            const materialsTable = $('#viewMaterialsTable');
            materialsTable.empty();

            collection.materials.forEach(materialId => {
                const material = materials.find(m => m.id === materialId);
                const programmed = Math.floor(Math.random() * 100) + 10; // Simulated
                const collected = collection.status === 'finalizada' ? Math.floor(programmed * 0.9) : 0;
                const materialStatus = collection.status === 'finalizada' ?
                    (collected >= programmed * 0.8 ? 'Completo' : 'Parcial') :
                    (collection.status === 'en-curso' ? 'En proceso' : 'Pendiente');

                const statusColor = materialStatus === 'Completo' ? 'text-success' :
                                  materialStatus === 'Parcial' ? 'text-warning' :
                                  materialStatus === 'En proceso' ? 'text-info' : 'text-muted';

                materialsTable.append(`
                    <tr>
                        <td>${material.name}</td>
                        <td>${programmed} kg</td>
                        <td>${collected} kg</td>
                        <td><span class="${statusColor} fw-semibold">${materialStatus}</span></td>
                    </tr>
                `);
            });

            // Show notes
            if (collection.notes && collection.notes.trim()) {
                $('#viewNotes').text(collection.notes);
                $('#viewNotesSection').show();
            } else {
                $('#viewNotesSection').hide();
            }

            // Show modal
            $('#viewCollectionModal').modal('show');
        }

        // Delete collection
        function deleteCollection(collectionId) {
            const collection = collections.find(c => c.id === collectionId);
            if (!collection) return;

            const client = clients.find(c => c.id === collection.clientId);

            // Populate delete modal
            $('#deleteCollectionId').val(collection.id);
            $('#deleteCollectionClient').text(client.name);
            $('#deleteCollectionDate').text(`Fecha: ${formatDate(collection.date)} - ${collection.time}`);

            // Show modal
            $('#deleteCollectionModal').modal('show');
        }

        // Confirm delete collection
        function confirmDeleteCollection() {
            const collectionId = parseInt($('#deleteCollectionId').val());

            // Remove collection from array
            collections = collections.filter(c => c.id !== collectionId);
            filteredCollections = [...collections];

            // Close modal
            $('#deleteCollectionModal').modal('hide');

            // Update table and stats
            renderCollectionsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Recolección Eliminada!',
                text: 'La recolección ha sido eliminada exitosamente',
                icon: 'success',
                confirmButtonColor: '#dc3545',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        // Show notification
        function showNotification(message, type = 'info') {
            const alertClass = type === 'success' ? 'alert-success' :
                              type === 'error' ? 'alert-danger' : 'alert-info';

            const notification = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed"
                     style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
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
