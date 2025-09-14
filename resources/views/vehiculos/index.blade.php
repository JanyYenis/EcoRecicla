@extends('layouts.index')

@section('css')
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-truck"></i>
                    Gestión de Vehículos
                </h1>
                <p class="welcome-subtitle mb-0">
                    Administra y gestiona la flota de vehículos del sistema de reciclaje
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" type="button" class="action-btn me-2" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
                    <i class="fas fa-plus"></i>
                    Agregar Vehículo
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card stats-total">
                <h3 class="stats-number" id="totalVehicles">0</h3>
                <p class="stats-label">Total Vehículos</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-active">
                <h3 class="stats-number" id="activeVehicles">0</h3>
                <p class="stats-label">Vehículos Activos</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-inactive">
                <h3 class="stats-number" id="inactiveVehicles">0</h3>
                <p class="stats-label">Vehículos Inactivos</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-assigned">
                <h3 class="stats-number" id="assignedVehicles">0</h3>
                <p class="stats-label">Con Recolector Asignado</p>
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
                    <input type="text" class="form-control search-input border-start-0" placeholder="Buscar por placa, tipo o recolector..." id="searchInput">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="active">Vehículos activos</option>
                    <option value="inactive">Vehículos inactivos</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="typeFilter">
                    <option value="">Todos los tipos</option>
                    <option value="camion">Camiones</option>
                    <option value="furgoneta">Furgonetas</option>
                    <option value="moto">Motocicletas</option>
                    <option value="triciclo">Triciclos</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    <span id="vehicleCount">0</span> encontrados
                </div>
            </div>
        </div>
    </div>

    <div class="main-card">
        <div class="card-header-custom">
            <h5 class="card-title">
                <i class="fas fa-list me-2"></i>
                Lista de Vehículos
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped" id="vehiclesTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">Placa</th>
                            <th width="15%">Tipo de Vehículo</th>
                            <th width="15%">Capacidad de Carga</th>
                            <th width="12%">Estado</th>
                            <th width="25%">Recolector Asignado</th>
                            <th width="13%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="vehiclesTableBody">
                    </tbody>
                </table>
            </div>

            <div class="empty-state d-none" id="emptyState">
                <i class="fas fa-truck"></i>
                <h5>No hay vehículos registrados</h5>
                <p class="mb-0">Comienza agregando tu primer vehículo al sistema</p>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <div class="text-muted">
            Mostrando <span id="showingFrom">0</span> a <span id="showingTo">0</span> de <span id="totalRecords">0</span> registros
        </div>
        <nav>
            <ul class="pagination" id="pagination">
                    Pagination will be generated here
            </ul>
        </nav>
    </div>
@endsection

@section('modal')
    @component('vehiculos.modals.crear')
    @endcomponent
    @component('vehiculos.modals.editar')
    @endcomponent
    @component('vehiculos.modals.eliminar')
    @endcomponent
@endsection

@section('js')
    <script>
        // Global variables
        let vehicles = [];
        let filteredVehicles = [];
        let currentPage = 1;
        const itemsPerPage = 10;
        let nextId = 1;

        // Sample data
        let collectors = [];

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            loadSelectOptions();
            renderVehiclesTable();
            updateStats();
        });

        // Load sample data
        function loadSampleData() {
            // Sample collectors
            collectors = [
                { id: 1, name: 'Juan Carlos Pérez Rodríguez', available: true },
                { id: 2, name: 'María José García López', available: true },
                { id: 3, name: 'Andrés Felipe López Martínez', available: true },
                { id: 4, name: 'Carmen Rosa Díaz Torres', available: true },
                { id: 5, name: 'Luis Alberto Torres Sánchez', available: true },
                { id: 6, name: 'Patricia Isabel Morales Vargas', available: true },
                { id: 7, name: 'Roberto Carlos Jiménez Herrera', available: true },
                { id: 8, name: 'Elena Sofía Ramírez Castro', available: true }
            ];

            // Sample vehicles
            vehicles = [
                {
                    id: 1,
                    plate: 'ECO-001',
                    type: 'camion',
                    capacity: 5,
                    capacityUnit: 'ton',
                    status: 'active',
                    collectorId: 1,
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    plate: 'ECO-002',
                    type: 'camion',
                    capacity: 3.5,
                    capacityUnit: 'ton',
                    status: 'active',
                    collectorId: 2,
                    createdAt: '2024-01-10'
                },
                {
                    id: 3,
                    plate: 'ECO-003',
                    type: 'furgoneta',
                    capacity: 1500,
                    capacityUnit: 'kg',
                    status: 'active',
                    collectorId: null,
                    createdAt: '2024-01-08'
                },
                {
                    id: 4,
                    plate: 'ECO-004',
                    type: 'furgoneta',
                    capacity: 1200,
                    capacityUnit: 'kg',
                    status: 'active',
                    collectorId: 3,
                    createdAt: '2024-01-05'
                },
                {
                    id: 5,
                    plate: 'MOT-001',
                    type: 'moto',
                    capacity: 150,
                    capacityUnit: 'kg',
                    status: 'active',
                    collectorId: 4,
                    createdAt: '2024-01-03'
                },
                {
                    id: 6,
                    plate: 'TRI-001',
                    type: 'triciclo',
                    capacity: 300,
                    capacityUnit: 'kg',
                    status: 'active',
                    collectorId: null,
                    createdAt: '2024-01-01'
                },
                {
                    id: 7,
                    plate: 'ECO-005',
                    type: 'camion',
                    capacity: 4,
                    capacityUnit: 'ton',
                    status: 'inactive',
                    collectorId: null,
                    createdAt: '2023-12-28'
                },
                {
                    id: 8,
                    plate: 'ECO-006',
                    type: 'furgoneta',
                    capacity: 1800,
                    capacityUnit: 'kg',
                    status: 'active',
                    collectorId: 5,
                    createdAt: '2023-12-25'
                }
            ];

            // Update collector availability
            vehicles.forEach(vehicle => {
                if (vehicle.collectorId) {
                    const collector = collectors.find(c => c.id === vehicle.collectorId);
                    if (collector) {
                        collector.available = false;
                    }
                }
            });

            nextId = Math.max(...vehicles.map(v => v.id)) + 1;
            filteredVehicles = [...vehicles];
        }

        // Setup event listeners
        function setupEventListeners() {
            $('#searchInput').on('input', function() {
                filterVehicles();
            });

            $('#statusFilter, #typeFilter').on('change', function() {
                filterVehicles();
            });

            // Form validation
            $('#addVehicleForm').on('submit', function(e) {
                e.preventDefault();
                saveVehicle();
            });

            $('#editVehicleForm').on('submit', function(e) {
                e.preventDefault();
                updateVehicle();
            });

            // Plate formatting
            $('#addPlate, #editPlate').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        }

        // Load select options
        function loadSelectOptions() {
            // Load collectors for add modal
            const addCollectorSelect = $('#addCollector');
            addCollectorSelect.find('option:not(:first)').remove();
            collectors.filter(c => c.available).forEach(collector => {
                addCollectorSelect.append(`<option value="${collector.id}">${collector.name}</option>`);
            });

            // Load collectors for edit modal (will be updated when editing)
            const editCollectorSelect = $('#editCollector');
            editCollectorSelect.find('option:not(:first)').remove();
            collectors.forEach(collector => {
                editCollectorSelect.append(`<option value="${collector.id}">${collector.name}</option>`);
            });
        }

        // Filter vehicles
        function filterVehicles() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const typeFilter = $('#typeFilter').val();

            filteredVehicles = vehicles.filter(vehicle => {
                const collector = vehicle.collectorId ? collectors.find(c => c.id === vehicle.collectorId) : null;
                const collectorName = collector ? collector.name.toLowerCase() : '';

                const matchesSearch = vehicle.plate.toLowerCase().includes(searchTerm) ||
                                    getTypeText(vehicle.type).toLowerCase().includes(searchTerm) ||
                                    collectorName.includes(searchTerm);

                const matchesStatus = !statusFilter || vehicle.status === statusFilter;
                const matchesType = !typeFilter || vehicle.type === typeFilter;

                return matchesSearch && matchesStatus && matchesType;
            });

            currentPage = 1;
            renderVehiclesTable();
        }

        // Render vehicles table
        function renderVehiclesTable() {
            const tbody = $('#vehiclesTableBody');
            const emptyState = $('#emptyState');

            if (filteredVehicles.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                $('#vehicleCount').text('0');
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredVehicles.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredVehicles.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((vehicle, index) => {
                const collector = vehicle.collectorId ? collectors.find(c => c.id === vehicle.collectorId) : null;

                const statusClass = vehicle.status === 'active' ? 'status-active' : 'status-inactive';
                const statusText = vehicle.status === 'active' ? 'Activo' : 'Inactivo';
                const statusIcon = vehicle.status === 'active' ? 'fa-check-circle' : 'fa-times-circle';

                const typeClass = `type-${vehicle.type}`;
                const typeText = getTypeText(vehicle.type);

                const collectorBadge = collector ?
                    `<span class="collector-badge">${collector.name}</span>` :
                    `<span class="collector-badge no-collector">Sin asignar</span>`;

                const capacityDisplay = formatCapacity(vehicle.capacity, vehicle.capacityUnit);

                const row = `
                    <tr>
                        <td>${startIndex + index + 1}</td>
                        <td>
                            <span class="plate-display">${vehicle.plate}</span>
                        </td>
                        <td>
                            <span class="vehicle-type-badge ${typeClass}">
                                <i class="fas ${getTypeIcon(vehicle.type)}"></i>
                                ${typeText}
                            </span>
                        </td>
                        <td>
                            <span class="capacity-display">
                                ${capacityDisplay}
                            </span>
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </td>
                        <td>
                            ${collectorBadge}
                        </td>
                        <td>
                            <div class="d-flex">
                                <button type="button" class="btn-action btn-edit" onclick="editVehicle(${vehicle.id})" title="Editar vehículo">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="deleteVehicle(${vehicle.id})" title="Eliminar vehículo">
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
            $('#vehicleCount').text(totalItems);
        }

        // Get type text
        function getTypeText(type) {
            const types = {
                'camion': 'Camión',
                'furgoneta': 'Furgoneta',
                'moto': 'Motocicleta',
                'triciclo': 'Triciclo'
            };
            return types[type] || 'Desconocido';
        }

        // Get type icon
        function getTypeIcon(type) {
            const icons = {
                'camion': 'fa-truck',
                'furgoneta': 'fa-shuttle-van',
                'moto': 'fa-motorcycle',
                'triciclo': 'fa-bicycle'
            };
            return icons[type] || 'fa-truck';
        }

        // Format capacity
        function formatCapacity(capacity, unit) {
            return `${capacity} <span class="capacity-unit">${unit}</span>`;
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
            const totalPages = Math.ceil(filteredVehicles.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderVehiclesTable();
        }

        // Update stats
        function updateStats() {
            const totalVehicles = vehicles.length;
            const activeVehicles = vehicles.filter(v => v.status === 'active').length;
            const inactiveVehicles = vehicles.filter(v => v.status === 'inactive').length;
            const assignedVehicles = vehicles.filter(v => v.collectorId !== null).length;

            // Animate counters
            animateCounter('#totalVehicles', totalVehicles);
            animateCounter('#activeVehicles', activeVehicles);
            animateCounter('#inactiveVehicles', inactiveVehicles);
            animateCounter('#assignedVehicles', assignedVehicles);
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

        // Validate plate format
        function validatePlate(plate) {
            // Colombian plate format: ABC-123 or ABC123
            const plateRegex = /^[A-Z]{3}-?[0-9]{3}$/;
            return plateRegex.test(plate);
        }

        // Save vehicle
        function saveVehicle() {
            const plate = $('#addPlate').val().trim().toUpperCase();
            const type = $('#addType').val();
            const capacity = parseFloat($('#addCapacity').val());
            const capacityUnit = $('#addCapacityUnit').val();
            const status = $('#addStatus').val();
            const collectorId = $('#addCollector').val() ? parseInt($('#addCollector').val()) : null;

            // Validation
            if (!plate || !type || !capacity || !status) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Validate plate format
            if (!validatePlate(plate)) {
                Swal.fire({
                    title: 'Error',
                    text: 'El formato de la placa no es válido. Use el formato ABC-123 o ABC123',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if plate already exists
            if (vehicles.some(v => v.plate === plate)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe un vehículo con esta placa',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Validate capacity
            if (capacity <= 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'La capacidad debe ser mayor a 0',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Create new vehicle
            const newVehicle = {
                id: nextId++,
                plate: plate,
                type: type,
                capacity: capacity,
                capacityUnit: capacityUnit,
                status: status,
                collectorId: collectorId,
                createdAt: new Date().toISOString().split('T')[0]
            };

            vehicles.push(newVehicle);
            filteredVehicles = [...vehicles];

            // Update collector availability
            if (collectorId) {
                const collector = collectors.find(c => c.id === collectorId);
                if (collector) {
                    collector.available = false;
                }
            }

            // Close modal and reset form
            $('#addVehicleModal').modal('hide');
            $('#addVehicleForm')[0].reset();

            // Update table, stats and select options
            renderVehiclesTable();
            updateStats();
            loadSelectOptions();

            // Show success message
            Swal.fire({
                title: '¡Vehículo Agregado!',
                text: 'El vehículo ha sido registrado exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Edit vehicle
        function editVehicle(vehicleId) {
            const vehicle = vehicles.find(v => v.id === vehicleId);
            if (!vehicle) return;

            // Populate form
            $('#editVehicleId').val(vehicle.id);
            $('#editPlate').val(vehicle.plate);
            $('#editType').val(vehicle.type);
            $('#editCapacity').val(vehicle.capacity);
            $('#editCapacityUnit').val(vehicle.capacityUnit);
            $('#editStatus').val(vehicle.status);

            // Update collector select to include current collector if assigned
            const editCollectorSelect = $('#editCollector');
            editCollectorSelect.find('option:not(:first)').remove();

            collectors.forEach(collector => {
                // Show available collectors or the currently assigned collector
                if (collector.available || collector.id === vehicle.collectorId) {
                    editCollectorSelect.append(`<option value="${collector.id}">${collector.name}</option>`);
                }
            });

            $('#editCollector').val(vehicle.collectorId || '');

            // Show modal
            $('#editVehicleModal').modal('show');
        }

        // Update vehicle
        function updateVehicle() {
            const vehicleId = parseInt($('#editVehicleId').val());
            const plate = $('#editPlate').val().trim().toUpperCase();
            const type = $('#editType').val();
            const capacity = parseFloat($('#editCapacity').val());
            const capacityUnit = $('#editCapacityUnit').val();
            const status = $('#editStatus').val();
            const collectorId = $('#editCollector').val() ? parseInt($('#editCollector').val()) : null;

            // Validation
            if (!plate || !type || !capacity || !status) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Validate plate format
            if (!validatePlate(plate)) {
                Swal.fire({
                    title: 'Error',
                    text: 'El formato de la placa no es válido. Use el formato ABC-123 o ABC123',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if plate already exists (excluding current vehicle)
            if (vehicles.some(v => v.plate === plate && v.id !== vehicleId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otro vehículo con esta placa',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Validate capacity
            if (capacity <= 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'La capacidad debe ser mayor a 0',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update vehicle
            const vehicleIndex = vehicles.findIndex(v => v.id === vehicleId);
            if (vehicleIndex !== -1) {
                const oldCollectorId = vehicles[vehicleIndex].collectorId;

                vehicles[vehicleIndex] = {
                    ...vehicles[vehicleIndex],
                    plate: plate,
                    type: type,
                    capacity: capacity,
                    capacityUnit: capacityUnit,
                    status: status,
                    collectorId: collectorId
                };

                // Update collector availability
                if (oldCollectorId !== collectorId) {
                    // Free old collector
                    if (oldCollectorId) {
                        const oldCollector = collectors.find(c => c.id === oldCollectorId);
                        if (oldCollector) {
                            oldCollector.available = true;
                        }
                    }

                    // Assign new collector
                    if (collectorId) {
                        const newCollector = collectors.find(c => c.id === collectorId);
                        if (newCollector) {
                            newCollector.available = false;
                        }
                    }
                }

                filteredVehicles = [...vehicles];

                // Close modal and reset form
                $('#editVehicleModal').modal('hide');
                $('#editVehicleForm')[0].reset();

                // Update table, stats and select options
                renderVehiclesTable();
                updateStats();
                loadSelectOptions();

                // Show success message
                Swal.fire({
                    title: '¡Vehículo Actualizado!',
                    text: 'Los datos del vehículo han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#007bff',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // Delete vehicle
        function deleteVehicle(vehicleId) {
            const vehicle = vehicles.find(v => v.id === vehicleId);
            if (!vehicle) return;

            // Populate delete modal
            $('#deleteVehicleId').val(vehicle.id);
            $('#deleteVehiclePlate').text(vehicle.plate);
            $('#deleteVehicleType').text(`${getTypeText(vehicle.type)} - ${formatCapacity(vehicle.capacity, vehicle.capacityUnit).replace(/<[^>]*>/g, '')}`);

            // Show modal
            $('#deleteVehicleModal').modal('show');
        }

        // Confirm delete vehicle
        function confirmDeleteVehicle() {
            const vehicleId = parseInt($('#deleteVehicleId').val());
            const vehicle = vehicles.find(v => v.id === vehicleId);

            // Free collector if assigned
            if (vehicle && vehicle.collectorId) {
                const collector = collectors.find(c => c.id === vehicle.collectorId);
                if (collector) {
                    collector.available = true;
                }
            }

            // Remove vehicle from array
            vehicles = vehicles.filter(v => v.id !== vehicleId);
            filteredVehicles = [...vehicles];

            // Close modal
            $('#deleteVehicleModal').modal('hide');

            // Update table, stats and select options
            renderVehiclesTable();
            updateStats();
            loadSelectOptions();

            // Show success message
            Swal.fire({
                title: '¡Vehículo Eliminado!',
                text: 'El vehículo ha sido eliminado exitosamente',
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
