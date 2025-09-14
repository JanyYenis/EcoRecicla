@extends('layouts.index')

@section('css')
    <style>
        /* Days Badges */
        .day-badge {
            background: rgba(0, 123, 255, 0.1);
            color: var(--blue);
            padding: 0.2rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
            margin: 0.1rem;
            display: inline-block;
            border: 1px solid rgba(0, 123, 255, 0.2);
        }

        /* Client Counter */
        .client-counter {
            background: rgba(32, 201, 151, 0.1);
            color: #0d6e5d;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(32, 201, 151, 0.2);
        }

        /* Vehicle and Collector Badges */
        .vehicle-badge {
            background: rgba(253, 126, 20, 0.1);
            color: #8a4a00;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(253, 126, 20, 0.2);
        }

        /* Clients Selection */
        .clients-container {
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

        /* Days Selection */
        .days-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .day-checkbox {
            flex: 1;
            min-width: 120px;
        }
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-route"></i>
                    Gestión de Rutas
                </h1>
                <p class="welcome-subtitle mb-0">
                    Administra y gestiona las rutas de recolección del sistema de reciclaje
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" type="button" class="action-btn me-2" data-bs-toggle="modal" data-bs-target="#addRouteModal">
                    <i class="fas fa-plus"></i>
                    Agregar Ruta
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card stats-total">
                <h3 class="stats-number" id="totalRoutes">0</h3>
                <p class="stats-label">Total Rutas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-active">
                <h3 class="stats-number" id="activeRoutes">0</h3>
                <p class="stats-label">Rutas Activas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-inactive">
                <h3 class="stats-number" id="inactiveRoutes">0</h3>
                <p class="stats-label">Rutas Inactivas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-clients">
                <h3 class="stats-number" id="totalClients">0</h3>
                <p class="stats-label">Clientes Atendidos</p>
            </div>
        </div>
    </div>

    <!-- Search Container -->
    <div class="search-container">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control search-input border-start-0" placeholder="Buscar rutas por nombre, vehículo o recolector..." id="searchInput">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="active">Rutas activas</option>
                    <option value="inactive">Rutas inactivas</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="dayFilter">
                    <option value="">Todos los días</option>
                    <option value="lunes">Lunes</option>
                    <option value="martes">Martes</option>
                    <option value="miercoles">Miércoles</option>
                    <option value="jueves">Jueves</option>
                    <option value="viernes">Viernes</option>
                    <option value="sabado">Sábado</option>
                    <option value="domingo">Domingo</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    <span id="routeCount">0</span> encontradas
                </div>
            </div>
        </div>
    </div>

    <!-- Routes Table -->
    <div class="main-card">
        <div class="card-header-custom">
            <h5 class="card-title">
                <i class="fas fa-list me-2"></i>
                Lista de Rutas
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped" id="routesTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="20%">Nombre de la Ruta</th>
                            <th width="15%">Vehículo Asignado</th>
                            <th width="15%">Recolector Responsable</th>
                            <th width="12%">Clientes Incluidos</th>
                            <th width="18%">Días de Operación</th>
                            <th width="8%">Estado</th>
                            <th width="7%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="routesTableBody">
                        <!-- Table content will be loaded here -->
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <div class="empty-state d-none" id="emptyState">
                <i class="fas fa-route"></i>
                <h5>No hay rutas registradas</h5>
                <p class="mb-0">Comienza creando tu primera ruta de recolección</p>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Mostrando <span id="showingFrom">0</span> a <span id="showingTo">0</span> de <span id="totalRecords">0</span> registros
        </div>
        <nav>
            <ul class="pagination" id="pagination">
                <!-- Pagination will be generated here -->
            </ul>
        </nav>
    </div>
@endsection

@section('modal')
    @component('rutas.modals.crear')
    @endcomponent
    @component('rutas.modals.editar')
    @endcomponent
    @component('rutas.modals.ver')
    @endcomponent
    @component('rutas.modals.eliminar')
    @endcomponent
@endsection

@section('js')
    <script>
        // Global variables
        let routes = [];
        let filteredRoutes = [];
        let currentPage = 1;
        const itemsPerPage = 10;
        let nextId = 1;

        // Sample data
        let vehicles = [];
        let collectors = [];
        let clients = [];

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            loadSelectOptions();
            renderRoutesTable();
            updateStats();
        });

        // Load sample data
        function loadSampleData() {
            // Sample vehicles
            vehicles = [
                { id: 1, name: 'Camión ECO-001', plate: 'ECO-001', available: true },
                { id: 2, name: 'Camión ECO-002', plate: 'ECO-002', available: true },
                { id: 3, name: 'Furgoneta ECO-003', plate: 'ECO-003', available: true },
                { id: 4, name: 'Furgoneta ECO-004', plate: 'ECO-004', available: true },
                { id: 5, name: 'Motocicleta MOT-001', plate: 'MOT-001', available: true },
                { id: 6, name: 'Triciclo TRI-001', plate: 'TRI-001', available: true }
            ];

            // Sample collectors
            collectors = [
                { id: 1, name: 'Juan Carlos Pérez Rodríguez', available: true },
                { id: 2, name: 'María José García López', available: true },
                { id: 3, name: 'Andrés Felipe López Martínez', available: true },
                { id: 4, name: 'Carmen Rosa Díaz Torres', available: true },
                { id: 5, name: 'Luis Alberto Torres Sánchez', available: true },
                { id: 6, name: 'Patricia Isabel Morales Vargas', available: true }
            ];

            // Sample clients
            clients = [
                { id: 1, name: 'María Elena González Rodríguez', address: 'Calle 45 #23-67, Barrio Los Pinos' },
                { id: 2, name: 'Carlos Alberto Martínez López', address: 'Carrera 78 #45-12, Barrio El Recreo' },
                { id: 3, name: 'Ana Sofía Ramírez Torres', address: 'Avenida 6 #34-56, Barrio San Antonio' },
                { id: 4, name: 'Luis Fernando Herrera Castro', address: 'Calle 12 #67-89, Barrio La Esperanza' },
                { id: 5, name: 'Patricia Isabel Moreno Díaz', address: 'Transversal 23 #45-78, Barrio Villa Nueva' },
                { id: 6, name: 'Roberto Carlos Jiménez Vargas', address: 'Diagonal 89 #12-34, Barrio Centro' },
                { id: 7, name: 'Elena Sofía Ramírez Castro', address: 'Calle 56 #78-90, Barrio Industrial' },
                { id: 8, name: 'Diego Alejandro Morales Herrera', address: 'Carrera 34 #56-78, Barrio Los Álamos' },
                { id: 9, name: 'Carmen Lucía Torres Jiménez', address: 'Avenida 12 #90-12, Barrio El Bosque' },
                { id: 10, name: 'Fernando José Vargas Moreno', address: 'Calle 78 #34-56, Barrio La Colina' },
                { id: 11, name: 'Gabriela Andrea Castro López', address: 'Transversal 45 #67-89, Barrio San José' },
                { id: 12, name: 'Ricardo Andrés Herrera Díaz', address: 'Diagonal 23 #12-45, Barrio El Paraíso' }
            ];

            // Sample routes
            routes = [
                {
                    id: 1,
                    name: 'Ruta Norte - Zona 1',
                    vehicleId: 1,
                    collectorId: 1,
                    clientIds: [1, 2, 3, 4],
                    operationDays: ['lunes', 'miercoles', 'viernes'],
                    status: 'active',
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    name: 'Ruta Sur - Zona 2',
                    vehicleId: 2,
                    collectorId: 2,
                    clientIds: [5, 6, 7],
                    operationDays: ['martes', 'jueves', 'sabado'],
                    status: 'active',
                    createdAt: '2024-01-10'
                },
                {
                    id: 3,
                    name: 'Ruta Centro - Zona 3',
                    vehicleId: 3,
                    collectorId: 3,
                    clientIds: [8, 9, 10],
                    operationDays: ['lunes', 'martes', 'miercoles', 'jueves', 'viernes'],
                    status: 'active',
                    createdAt: '2024-01-08'
                },
                {
                    id: 4,
                    name: 'Ruta Este - Zona 4',
                    vehicleId: 4,
                    collectorId: 4,
                    clientIds: [11, 12],
                    operationDays: ['sabado', 'domingo'],
                    status: 'inactive',
                    createdAt: '2024-01-05'
                },
                {
                    id: 5,
                    name: 'Ruta Oeste - Zona 5',
                    vehicleId: 5,
                    collectorId: 5,
                    clientIds: [1, 5, 9],
                    operationDays: ['lunes', 'viernes'],
                    status: 'active',
                    createdAt: '2024-01-03'
                }
            ];

            // Update availability
            routes.forEach(route => {
                const vehicle = vehicles.find(v => v.id === route.vehicleId);
                const collector = collectors.find(c => c.id === route.collectorId);
                if (vehicle) vehicle.available = false;
                if (collector) collector.available = false;
            });

            nextId = Math.max(...routes.map(r => r.id)) + 1;
            filteredRoutes = [...routes];
        }

        // Setup event listeners
        function setupEventListeners() {
            $('#searchInput').on('input', function() {
                filterRoutes();
            });

            $('#statusFilter, #dayFilter').on('change', function() {
                filterRoutes();
            });

            // Form validation
            $('#addRouteForm').on('submit', function(e) {
                e.preventDefault();
                saveRoute();
            });

            $('#editRouteForm').on('submit', function(e) {
                e.preventDefault();
                updateRoute();
            });
        }

        // Load select options
        function loadSelectOptions() {
            // Load vehicles for add modal
            const addVehicleSelect = $('#addRouteVehicle');
            addVehicleSelect.find('option:not(:first)').remove();
            vehicles.filter(v => v.available).forEach(vehicle => {
                addVehicleSelect.append(`<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate})</option>`);
            });

            // Load collectors for add modal
            const addCollectorSelect = $('#addRouteCollector');
            addCollectorSelect.find('option:not(:first)').remove();
            collectors.filter(c => c.available).forEach(collector => {
                addCollectorSelect.append(`<option value="${collector.id}">${collector.name}</option>`);
            });

            // Load vehicles for edit modal
            const editVehicleSelect = $('#editRouteVehicle');
            editVehicleSelect.find('option:not(:first)').remove();
            vehicles.forEach(vehicle => {
                editVehicleSelect.append(`<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate})</option>`);
            });

            // Load collectors for edit modal
            const editCollectorSelect = $('#editRouteCollector');
            editCollectorSelect.find('option:not(:first)').remove();
            collectors.forEach(collector => {
                editCollectorSelect.append(`<option value="${collector.id}">${collector.name}</option>`);
            });

            // Load clients
            const clientContainers = ['#addClientsContainer', '#editClientsContainer'];
            clientContainers.forEach(selector => {
                const container = $(selector);
                container.empty();
                clients.forEach(client => {
                    container.append(`
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="${client.id}" id="${selector.replace('#', '')}Client${client.id}">
                            <label class="form-check-label" for="${selector.replace('#', '')}Client${client.id}">
                                <strong>${client.name}</strong><br>
                                <small class="text-muted">${client.address}</small>
                            </label>
                        </div>
                    `);
                });
            });
        }

        // Filter routes
        function filterRoutes() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const dayFilter = $('#dayFilter').val();

            filteredRoutes = routes.filter(route => {
                const vehicle = vehicles.find(v => v.id === route.vehicleId);
                const collector = collectors.find(c => c.id === route.collectorId);

                const matchesSearch = route.name.toLowerCase().includes(searchTerm) ||
                                    (vehicle && vehicle.name.toLowerCase().includes(searchTerm)) ||
                                    (collector && collector.name.toLowerCase().includes(searchTerm));

                const matchesStatus = !statusFilter || route.status === statusFilter;
                const matchesDay = !dayFilter || route.operationDays.includes(dayFilter);

                return matchesSearch && matchesStatus && matchesDay;
            });

            currentPage = 1;
            renderRoutesTable();
        }

        // Render routes table
        function renderRoutesTable() {
            const tbody = $('#routesTableBody');
            const emptyState = $('#emptyState');

            if (filteredRoutes.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                $('#routeCount').text('0');
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredRoutes.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredRoutes.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((route, index) => {
                const vehicle = vehicles.find(v => v.id === route.vehicleId);
                const collector = collectors.find(c => c.id === route.collectorId);

                const statusClass = route.status === 'active' ? 'status-active' : 'status-inactive';
                const statusText = route.status === 'active' ? 'Activa' : 'Inactiva';
                const statusIcon = route.status === 'active' ? 'fa-check-circle' : 'fa-times-circle';

                const daysBadges = route.operationDays.map(day =>
                    `<span class="day-badge">${getDayText(day)}</span>`
                ).join(' ');

                const clientCount = route.clientIds.length;

                const row = `
                    <tr>
                        <td>${startIndex + index + 1}</td>
                        <td>
                            <div class="route-name">${route.name}</div>
                            <div class="route-description">Creada el ${formatDate(route.createdAt)}</div>
                        </td>
                        <td>
                            <span class="vehicle-badge">
                                <i class="fas fa-truck me-1"></i>
                                ${vehicle ? vehicle.name : 'Sin asignar'}
                            </span>
                        </td>
                        <td>
                            <span class="collector-badge">
                                <i class="fas fa-user me-1"></i>
                                ${collector ? collector.name : 'Sin asignar'}
                            </span>
                        </td>
                        <td>
                            <span class="client-counter">
                                <i class="fas fa-users me-1"></i>
                                ${clientCount} cliente${clientCount !== 1 ? 's' : ''}
                            </span>
                        </td>
                        <td>
                            ${daysBadges}
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex">
                                <button type="button" class="btn-action btn-view" onclick="viewRoute(${route.id})" title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn-action btn-edit" onclick="editRoute(${route.id})" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="deleteRoute(${route.id})" title="Eliminar">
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
            $('#routeCount').text(totalItems);
        }

        // Get day text
        function getDayText(day) {
            const days = {
                'lunes': 'Lun',
                'martes': 'Mar',
                'miercoles': 'Mié',
                'jueves': 'Jue',
                'viernes': 'Vie',
                'sabado': 'Sáb',
                'domingo': 'Dom'
            };
            return days[day] || day;
        }

        // Get full day text
        function getFullDayText(day) {
            const days = {
                'lunes': 'Lunes',
                'martes': 'Martes',
                'miercoles': 'Miércoles',
                'jueves': 'Jueves',
                'viernes': 'Viernes',
                'sabado': 'Sábado',
                'domingo': 'Domingo'
            };
            return days[day] || day;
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
            const totalPages = Math.ceil(filteredRoutes.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderRoutesTable();
        }

        // Update stats
        function updateStats() {
            const totalRoutes = routes.length;
            const activeRoutes = routes.filter(r => r.status === 'active').length;
            const inactiveRoutes = routes.filter(r => r.status === 'inactive').length;
            const totalClients = [...new Set(routes.flatMap(r => r.clientIds))].length;

            // Animate counters
            animateCounter('#totalRoutes', totalRoutes);
            animateCounter('#activeRoutes', activeRoutes);
            animateCounter('#inactiveRoutes', inactiveRoutes);
            animateCounter('#totalClients', totalClients);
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

        // Save route
        function saveRoute() {
            const name = $('#addRouteName').val().trim();
            const status = $('#addRouteStatus').val();
            const vehicleId = parseInt($('#addRouteVehicle').val());
            const collectorId = parseInt($('#addRouteCollector').val());

            // Get selected days
            const selectedDays = [];
            $('#addRouteModal input[type="checkbox"]:checked').each(function() {
                if ($(this).val() !== 'on') { // Exclude client checkboxes
                    selectedDays.push($(this).val());
                }
            });

            // Get selected clients
            const selectedClients = [];
            $('#addClientsContainer input[type="checkbox"]:checked').each(function() {
                selectedClients.push(parseInt($(this).val()));
            });

            // Validation
            if (!name || !status || !vehicleId || !collectorId) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (selectedDays.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe seleccionar al menos un día de operación',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (selectedClients.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe seleccionar al menos un cliente para la ruta',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if route name already exists
            if (routes.some(r => r.name.toLowerCase() === name.toLowerCase())) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe una ruta con este nombre',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Create new route
            const newRoute = {
                id: nextId++,
                name: name,
                vehicleId: vehicleId,
                collectorId: collectorId,
                clientIds: selectedClients,
                operationDays: selectedDays,
                status: status,
                createdAt: new Date().toISOString().split('T')[0]
            };

            routes.push(newRoute);
            filteredRoutes = [...routes];

            // Update availability
            const vehicle = vehicles.find(v => v.id === vehicleId);
            const collector = collectors.find(c => c.id === collectorId);
            if (vehicle) vehicle.available = false;
            if (collector) collector.available = false;

            // Close modal and reset form
            $('#addRouteModal').modal('hide');
            $('#addRouteForm')[0].reset();
            $('#addClientsContainer input[type="checkbox"]').prop('checked', false);

            // Update table, stats and select options
            renderRoutesTable();
            updateStats();
            loadSelectOptions();

            // Show success message
            Swal.fire({
                title: '¡Ruta Creada!',
                text: 'La ruta ha sido creada exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Edit route
        function editRoute(routeId) {
            const route = routes.find(r => r.id === routeId);
            if (!route) return;

            // Populate form
            $('#editRouteId').val(route.id);
            $('#editRouteName').val(route.name);
            $('#editRouteStatus').val(route.status);

            // Update vehicle select to include current vehicle if assigned
            const editVehicleSelect = $('#editRouteVehicle');
            editVehicleSelect.find('option:not(:first)').remove();
            vehicles.forEach(vehicle => {
                if (vehicle.available || vehicle.id === route.vehicleId) {
                    editVehicleSelect.append(`<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate})</option>`);
                }
            });
            $('#editRouteVehicle').val(route.vehicleId);

            // Update collector select to include current collector if assigned
            const editCollectorSelect = $('#editRouteCollector');
            editCollectorSelect.find('option:not(:first)').remove();
            collectors.forEach(collector => {
                if (collector.available || collector.id === route.collectorId) {
                    editCollectorSelect.append(`<option value="${collector.id}">${collector.name}</option>`);
                }
            });
            $('#editRouteCollector').val(route.collectorId);

            // Check selected days
            $('#editRouteModal input[type="checkbox"]').prop('checked', false);
            route.operationDays.forEach(day => {
                $(`#editDay${day.charAt(0).toUpperCase() + day.slice(1)}`).prop('checked', true);
            });

            // Check selected clients
            $('#editClientsContainer input[type="checkbox"]').prop('checked', false);
            route.clientIds.forEach(clientId => {
                $(`#editClientsContainerClient${clientId}`).prop('checked', true);
            });

            // Show modal
            $('#editRouteModal').modal('show');
        }

        // Update route
        function updateRoute() {
            const routeId = parseInt($('#editRouteId').val());
            const name = $('#editRouteName').val().trim();
            const status = $('#editRouteStatus').val();
            const vehicleId = parseInt($('#editRouteVehicle').val());
            const collectorId = parseInt($('#editRouteCollector').val());

            // Get selected days
            const selectedDays = [];
            $('#editRouteModal .days-container input[type="checkbox"]:checked').each(function() {
                selectedDays.push($(this).val());
            });

            // Get selected clients
            const selectedClients = [];
            $('#editClientsContainer input[type="checkbox"]:checked').each(function() {
                selectedClients.push(parseInt($(this).val()));
            });

            // Validation
            if (!name || !status || !vehicleId || !collectorId) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (selectedDays.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe seleccionar al menos un día de operación',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (selectedClients.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe seleccionar al menos un cliente para la ruta',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if route name already exists (excluding current route)
            if (routes.some(r => r.name.toLowerCase() === name.toLowerCase() && r.id !== routeId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otra ruta con este nombre',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update route
            const routeIndex = routes.findIndex(r => r.id === routeId);
            if (routeIndex !== -1) {
                const oldVehicleId = routes[routeIndex].vehicleId;
                const oldCollectorId = routes[routeIndex].collectorId;

                routes[routeIndex] = {
                    ...routes[routeIndex],
                    name: name,
                    vehicleId: vehicleId,
                    collectorId: collectorId,
                    clientIds: selectedClients,
                    operationDays: selectedDays,
                    status: status
                };

                // Update availability
                if (oldVehicleId !== vehicleId) {
                    // Free old vehicle
                    if (oldVehicleId) {
                        const oldVehicle = vehicles.find(v => v.id === oldVehicleId);
                        if (oldVehicle) oldVehicle.available = true;
                    }

                    // Assign new vehicle
                    if (vehicleId) {
                        const newVehicle = vehicles.find(v => v.id === vehicleId);
                        if (newVehicle) newVehicle.available = false;
                    }
                }

                if (oldCollectorId !== collectorId) {
                    // Free old collector
                    if (oldCollectorId) {
                        const oldCollector = collectors.find(c => c.id === oldCollectorId);
                        if (oldCollector) oldCollector.available = true;
                    }

                    // Assign new collector
                    if (collectorId) {
                        const newCollector = collectors.find(c => c.id === collectorId);
                        if (newCollector) newCollector.available = false;
                    }
                }

                filteredRoutes = [...routes];

                // Close modal and reset form
                $('#editRouteModal').modal('hide');
                $('#editRouteForm')[0].reset();

                // Update table, stats and select options
                renderRoutesTable();
                updateStats();
                loadSelectOptions();

                // Show success message
                Swal.fire({
                    title: '¡Ruta Actualizada!',
                    text: 'Los datos de la ruta han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#007bff',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // View route
        function viewRoute(routeId) {
            const route = routes.find(r => r.id === routeId);
            if (!route) return;

            const vehicle = vehicles.find(v => v.id === route.vehicleId);
            const collector = collectors.find(c => c.id === route.collectorId);

            // Populate view modal
            $('#viewRouteName').text(route.name);

            const statusClass = route.status === 'active' ? 'status-active' : 'status-inactive';
            const statusText = route.status === 'active' ? 'Activa' : 'Inactiva';
            const statusIcon = route.status === 'active' ? 'fa-check-circle' : 'fa-times-circle';
            $('#viewRouteStatus').html(`<span class="status-badge ${statusClass}"><i class="fas ${statusIcon}"></i> ${statusText}</span>`);

            $('#viewRouteVehicle').text(vehicle ? `${vehicle.name} (${vehicle.plate})` : 'Sin asignar');
            $('#viewRouteCollector').text(collector ? collector.name : 'Sin asignar');

            // Show operation days
            const daysBadges = route.operationDays.map(day =>
                `<span class="day-badge">${getFullDayText(day)}</span>`
            ).join(' ');
            $('#viewRouteDays').html(daysBadges);

            $('#viewRouteClientCount').text(`${route.clientIds.length} cliente${route.clientIds.length !== 1 ? 's' : ''}`);

            // Load clients table
            const clientsTable = $('#viewClientsTable');
            clientsTable.empty();

            route.clientIds.forEach((clientId, index) => {
                const client = clients.find(c => c.id === clientId);
                if (client) {
                    clientsTable.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td>${client.name}</td>
                            <td>${client.address}</td>
                        </tr>
                    `);
                }
            });

            // Show modal
            $('#viewRouteModal').modal('show');
        }

        // Delete route
        function deleteRoute(routeId) {
            const route = routes.find(r => r.id === routeId);
            if (!route) return;

            const vehicle = vehicles.find(v => v.id === route.vehicleId);
            const collector = collectors.find(c => c.id === route.collectorId);

            // Populate delete modal
            $('#deleteRouteId').val(route.id);
            $('#deleteRouteName').text(route.name);
            $('#deleteRouteInfo').text(`${route.clientIds.length} cliente${route.clientIds.length !== 1 ? 's' : ''} - ${vehicle ? vehicle.name : 'Sin vehículo'} - ${collector ? collector.name : 'Sin recolector'}`);

            // Show modal
            $('#deleteRouteModal').modal('show');
        }

        // Confirm delete route
        function confirmDeleteRoute() {
            const routeId = parseInt($('#deleteRouteId').val());
            const route = routes.find(r => r.id === routeId);

            // Free vehicle and collector if assigned
            if (route) {
                if (route.vehicleId) {
                    const vehicle = vehicles.find(v => v.id === route.vehicleId);
                    if (vehicle) vehicle.available = true;
                }

                if (route.collectorId) {
                    const collector = collectors.find(c => c.id === route.collectorId);
                    if (collector) collector.available = true;
                }
            }

            // Remove route from array
            routes = routes.filter(r => r.id !== routeId);
            filteredRoutes = [...routes];

            // Close modal
            $('#deleteRouteModal').modal('hide');

            // Update table, stats and select options
            renderRoutesTable();
            updateStats();
            loadSelectOptions();

            // Show success message
            Swal.fire({
                title: '¡Ruta Eliminada!',
                text: 'La ruta ha sido eliminada exitosamente',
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
