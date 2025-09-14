@extends('layouts.index')

@section('css')
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-user-shield"></i>
                    Gestión de Recolectores
                </h1>
                <p class="welcome-subtitle mb-0">
                    Administra y gestiona el equipo de recolectores del sistema de reciclaje
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" type="button" class="action-btn me-2" data-bs-toggle="modal" data-bs-target="#addCollectorModal">
                    <i class="fas fa-plus"></i>
                    Agregar Recolector
                </a>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4">
        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="totalCollectors">0</h3>
                    <p class="stats-label">Total Recolectores</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="activeCollectors">0</h3>
                    <p class="stats-label">Recolectores Activos</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="withVehicle">0</h3>
                    <p class="stats-label">Con Vehículo Asignado</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="newCollectors">0</h3>
                    <p class="stats-label">Nuevos Este Mes</p>
                </div>
            </div>
        </div>

        <!-- Search Container -->
        <div class="search-container">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control search-input border-start-0" placeholder="Buscar recolectores por nombre, documento o email..." id="searchInput">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="vehicleFilter">
                        <option value="">Todos los recolectores</option>
                        <option value="with-vehicle">Con vehículo asignado</option>
                        <option value="without-vehicle">Sin vehículo asignado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        <span id="collectorCount">0</span> recolectores encontrados
                    </div>
                </div>
            </div>
        </div>

        <!-- Collectors Table -->
        <div class="main-card">
            <div class="card-header-custom">
                <h5 class="card-title">
                    <i class="fas fa-list me-2"></i>
                    Lista de Recolectores
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped" id="collectorsTable">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="20%">Nombre Completo</th>
                                <th width="12%">Documento</th>
                                <th width="15%">Contacto</th>
                                <th width="25%">Dirección</th>
                                <th width="15%">Vehículo Asignado</th>
                                <th width="8%">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="collectorsTableBody">
                            <!-- Table content will be loaded here -->
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div class="empty-state d-none" id="emptyState">
                    <i class="fas fa-user-hard-hat"></i>
                    <h5>No hay recolectores registrados</h5>
                    <p class="mb-0">Comienza agregando tu primer recolector al sistema</p>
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
    </div>
@endsection

@section('modal')
    @component('recolectores.modals.crear')
    @endcomponent
    @component('recolectores.modals.editar')
    @endcomponent
    @component('recolectores.modals.eliminar')
    @endcomponent
@endsection

@section('js')
<script>
        // Global variables
        let collectors = [];
        let filteredCollectors = [];
        let currentPage = 1;
        const itemsPerPage = 10;
        let nextId = 1;

        // Sample data
        let vehicles = [];

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            loadSelectOptions();
            renderCollectorsTable();
            updateStats();
        });

        // Load sample data
        function loadSampleData() {
            // Sample vehicles
            vehicles = [
                { id: 1, name: 'Camión ECO-001', plate: 'ABC-123', available: true },
                { id: 2, name: 'Camión ECO-002', plate: 'DEF-456', available: true },
                { id: 3, name: 'Camión ECO-003', plate: 'GHI-789', available: true },
                { id: 4, name: 'Furgón ECO-004', plate: 'JKL-012', available: true },
                { id: 5, name: 'Camión ECO-005', plate: 'MNO-345', available: true },
                { id: 6, name: 'Furgón ECO-006', plate: 'PQR-678', available: true }
            ];

            // Sample collectors
            collectors = [
                {
                    id: 1,
                    fullName: 'Juan Carlos Pérez Rodríguez',
                    document: '12345678',
                    phone: '+57 300 123 4567',
                    address: 'Calle 45 #23-67, Barrio Los Pinos, Bogotá',
                    email: 'juan.perez@ecorecicla.com',
                    vehicleId: 1,
                    status: 'active',
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    fullName: 'María José García López',
                    document: '87654321',
                    phone: '+57 301 987 6543',
                    address: 'Carrera 78 #45-12, Barrio El Recreo, Medellín',
                    email: 'maria.garcia@ecorecicla.com',
                    vehicleId: 2,
                    status: 'active',
                    createdAt: '2024-01-10'
                },
                {
                    id: 3,
                    fullName: 'Andrés Felipe López Martínez',
                    document: '11223344',
                    phone: '+57 302 456 7890',
                    address: 'Avenida 6 #34-56, Barrio San Antonio, Cali',
                    email: 'andres.lopez@ecorecicla.com',
                    vehicleId: null,
                    status: 'active',
                    createdAt: '2024-01-08'
                },
                {
                    id: 4,
                    fullName: 'Carmen Rosa Díaz Torres',
                    document: '55667788',
                    phone: '+57 303 789 0123',
                    address: 'Calle 12 #67-89, Barrio La Esperanza, Barranquilla',
                    email: 'carmen.diaz@ecorecicla.com',
                    vehicleId: 3,
                    status: 'active',
                    createdAt: '2024-01-05'
                },
                {
                    id: 5,
                    fullName: 'Luis Alberto Torres Sánchez',
                    document: '99887766',
                    phone: '+57 304 012 3456',
                    address: 'Transversal 23 #45-78, Barrio Villa Nueva, Cartagena',
                    email: 'luis.torres@ecorecicla.com',
                    vehicleId: null,
                    status: 'active',
                    createdAt: '2024-01-03'
                },
                {
                    id: 6,
                    fullName: 'Patricia Isabel Morales Vargas',
                    document: '44556677',
                    phone: '+57 305 345 6789',
                    address: 'Diagonal 89 #12-34, Barrio Centro, Bucaramanga',
                    email: 'patricia.morales@ecorecicla.com',
                    vehicleId: 4,
                    status: 'active',
                    createdAt: '2024-01-01'
                },
                {
                    id: 7,
                    fullName: 'Roberto Carlos Jiménez Herrera',
                    document: '33445566',
                    phone: '+57 306 678 9012',
                    address: 'Calle 56 #78-90, Barrio Industrial, Pereira',
                    email: 'roberto.jimenez@ecorecicla.com',
                    vehicleId: null,
                    status: 'active',
                    createdAt: '2023-12-28'
                },
                {
                    id: 8,
                    fullName: 'Elena Sofía Ramírez Castro',
                    document: '22334455',
                    phone: '+57 307 901 2345',
                    address: 'Carrera 34 #56-78, Barrio Los Álamos, Manizales',
                    email: 'elena.ramirez@ecorecicla.com',
                    vehicleId: 5,
                    status: 'active',
                    createdAt: '2023-12-25'
                }
            ];

            // Update vehicle availability
            collectors.forEach(collector => {
                if (collector.vehicleId) {
                    const vehicle = vehicles.find(v => v.id === collector.vehicleId);
                    if (vehicle) {
                        vehicle.available = false;
                    }
                }
            });

            nextId = Math.max(...collectors.map(c => c.id)) + 1;
            filteredCollectors = [...collectors];
        }

        // Setup event listeners
        function setupEventListeners() {
            $('#searchInput').on('input', function() {
                filterCollectors();
            });

            $('#vehicleFilter').on('change', function() {
                filterCollectors();
            });

            // Form validation
            $('#addCollectorForm').on('submit', function(e) {
                e.preventDefault();
                saveCollector();
            });

            $('#editCollectorForm').on('submit', function(e) {
                e.preventDefault();
                updateCollector();
            });
        }

        // Load select options
        function loadSelectOptions() {
            // Load vehicles for add modal
            const addVehicleSelect = $('#addVehicle');
            addVehicleSelect.find('option:not(:first)').remove();
            vehicles.filter(v => v.available).forEach(vehicle => {
                addVehicleSelect.append(`<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate})</option>`);
            });

            // Load vehicles for edit modal (will be updated when editing)
            const editVehicleSelect = $('#editVehicle');
            editVehicleSelect.find('option:not(:first)').remove();
            vehicles.forEach(vehicle => {
                editVehicleSelect.append(`<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate})</option>`);
            });
        }

        // Filter collectors
        function filterCollectors() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const vehicleFilter = $('#vehicleFilter').val();

            filteredCollectors = collectors.filter(collector => {
                const matchesSearch = collector.fullName.toLowerCase().includes(searchTerm) ||
                                    collector.document.includes(searchTerm) ||
                                    collector.email.toLowerCase().includes(searchTerm) ||
                                    collector.phone.includes(searchTerm);

                let matchesVehicle = true;
                if (vehicleFilter === 'with-vehicle') {
                    matchesVehicle = collector.vehicleId !== null;
                } else if (vehicleFilter === 'without-vehicle') {
                    matchesVehicle = collector.vehicleId === null;
                }

                return matchesSearch && matchesVehicle;
            });

            currentPage = 1;
            renderCollectorsTable();
        }

        // Render collectors table
        function renderCollectorsTable() {
            const tbody = $('#collectorsTableBody');
            const emptyState = $('#emptyState');

            if (filteredCollectors.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                $('#collectorCount').text('0');
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredCollectors.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredCollectors.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((collector, index) => {
                const vehicle = collector.vehicleId ? vehicles.find(v => v.id === collector.vehicleId) : null;
                const vehicleBadge = vehicle ?
                    `<span class="vehicle-badge">${vehicle.name}<br><small>${vehicle.plate}</small></span>` :
                    `<span class="vehicle-badge no-vehicle">Sin asignar</span>`;

                const row = `
                    <tr>
                        <td>${startIndex + index + 1}</td>
                        <td>
                            <div class="fw-semibold">${collector.fullName}</div>
                            <small class="text-muted">Recolector desde ${formatDate(collector.createdAt)}</small>
                        </td>
                        <td>
                            <span class="fw-medium">${collector.document}</span>
                        </td>
                        <td>
                            <div class="contact-info">
                                <span class="phone">${collector.phone}</span>
                                <span class="email">${collector.email}</span>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted" title="${collector.address}">
                                ${collector.address.length > 40 ? collector.address.substring(0, 40) + '...' : collector.address}
                            </span>
                        </td>
                        <td>
                            ${vehicleBadge}
                        </td>
                        <td>
                            <div class="d-flex">
                                <button type="button" class="btn-action btn-edit" onclick="editCollector(${collector.id})" title="Editar recolector">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="deleteCollector(${collector.id})" title="Eliminar recolector">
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
            $('#collectorCount').text(totalItems);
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
            const totalPages = Math.ceil(filteredCollectors.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderCollectorsTable();
        }

        // Update stats
        function updateStats() {
            const totalCollectors = collectors.length;
            const activeCollectors = collectors.filter(c => c.status === 'active').length;
            const withVehicle = collectors.filter(c => c.vehicleId !== null).length;
            const newCollectors = collectors.filter(c => {
                const collectorDate = new Date(c.createdAt);
                const currentDate = new Date();
                return collectorDate.getMonth() === currentDate.getMonth() &&
                       collectorDate.getFullYear() === currentDate.getFullYear();
            }).length;

            // Animate counters
            animateCounter('#totalCollectors', totalCollectors);
            animateCounter('#activeCollectors', activeCollectors);
            animateCounter('#withVehicle', withVehicle);
            animateCounter('#newCollectors', newCollectors);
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

        // Save collector
        function saveCollector() {
            const fullName = $('#addFullName').val().trim();
            const document = $('#addDocument').val().trim();
            const phone = $('#addPhone').val().trim();
            const address = $('#addAddress').val().trim();
            const email = $('#addEmail').val().trim();
            const vehicleId = $('#addVehicle').val() ? parseInt($('#addVehicle').val()) : null;

            // Validation
            if (!fullName || !document || !phone || !address || !email) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if document already exists
            if (collectors.some(c => c.document === document)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe un recolector con este documento',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if email already exists
            if (collectors.some(c => c.email === email)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe un recolector con este email',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Create new collector
            const newCollector = {
                id: nextId++,
                fullName: fullName,
                document: document,
                phone: phone,
                address: address,
                email: email,
                vehicleId: vehicleId,
                status: 'active',
                createdAt: new Date().toISOString().split('T')[0]
            };

            collectors.push(newCollector);
            filteredCollectors = [...collectors];

            // Update vehicle availability
            if (vehicleId) {
                const vehicle = vehicles.find(v => v.id === vehicleId);
                if (vehicle) {
                    vehicle.available = false;
                }
            }

            // Close modal and reset form
            $('#addCollectorModal').modal('hide');
            $('#addCollectorForm')[0].reset();

            // Update table, stats and select options
            renderCollectorsTable();
            updateStats();
            loadSelectOptions();

            // Show success message
            Swal.fire({
                title: '¡Recolector Agregado!',
                text: 'El recolector ha sido registrado exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Edit collector
        function editCollector(collectorId) {
            const collector = collectors.find(c => c.id === collectorId);
            if (!collector) return;

            // Populate form
            $('#editCollectorId').val(collector.id);
            $('#editFullName').val(collector.fullName);
            $('#editDocument').val(collector.document);
            $('#editPhone').val(collector.phone);
            $('#editAddress').val(collector.address);
            $('#editEmail').val(collector.email);

            // Update vehicle select to include current vehicle if assigned
            const editVehicleSelect = $('#editVehicle');
            editVehicleSelect.find('option:not(:first)').remove();

            vehicles.forEach(vehicle => {
                // Show available vehicles or the currently assigned vehicle
                if (vehicle.available || vehicle.id === collector.vehicleId) {
                    editVehicleSelect.append(`<option value="${vehicle.id}">${vehicle.name} (${vehicle.plate})</option>`);
                }
            });

            $('#editVehicle').val(collector.vehicleId || '');

            // Show modal
            $('#editCollectorModal').modal('show');
        }

        // Update collector
        function updateCollector() {
            const collectorId = parseInt($('#editCollectorId').val());
            const fullName = $('#editFullName').val().trim();
            const document = $('#editDocument').val().trim();
            const phone = $('#editPhone').val().trim();
            const address = $('#editAddress').val().trim();
            const email = $('#editEmail').val().trim();
            const vehicleId = $('#editVehicle').val() ? parseInt($('#editVehicle').val()) : null;

            // Validation
            if (!fullName || !document || !phone || !address || !email) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if document already exists (excluding current collector)
            if (collectors.some(c => c.document === document && c.id !== collectorId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otro recolector con este documento',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if email already exists (excluding current collector)
            if (collectors.some(c => c.email === email && c.id !== collectorId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otro recolector con este email',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update collector
            const collectorIndex = collectors.findIndex(c => c.id === collectorId);
            if (collectorIndex !== -1) {
                const oldVehicleId = collectors[collectorIndex].vehicleId;

                collectors[collectorIndex] = {
                    ...collectors[collectorIndex],
                    fullName: fullName,
                    document: document,
                    phone: phone,
                    address: address,
                    email: email,
                    vehicleId: vehicleId
                };

                // Update vehicle availability
                if (oldVehicleId !== vehicleId) {
                    // Free old vehicle
                    if (oldVehicleId) {
                        const oldVehicle = vehicles.find(v => v.id === oldVehicleId);
                        if (oldVehicle) {
                            oldVehicle.available = true;
                        }
                    }

                    // Assign new vehicle
                    if (vehicleId) {
                        const newVehicle = vehicles.find(v => v.id === vehicleId);
                        if (newVehicle) {
                            newVehicle.available = false;
                        }
                    }
                }

                filteredCollectors = [...collectors];

                // Close modal and reset form
                $('#editCollectorModal').modal('hide');
                $('#editCollectorForm')[0].reset();

                // Update table, stats and select options
                renderCollectorsTable();
                updateStats();
                loadSelectOptions();

                // Show success message
                Swal.fire({
                    title: '¡Recolector Actualizado!',
                    text: 'Los datos del recolector han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#007bff',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // Delete collector
        function deleteCollector(collectorId) {
            const collector = collectors.find(c => c.id === collectorId);
            if (!collector) return;

            // Populate delete modal
            $('#deleteCollectorId').val(collector.id);
            $('#deleteCollectorName').text(collector.fullName);
            $('#deleteCollectorDocument').text(`Documento: ${collector.document}`);

            // Show modal
            $('#deleteCollectorModal').modal('show');
        }

        // Confirm delete collector
        function confirmDeleteCollector() {
            const collectorId = parseInt($('#deleteCollectorId').val());
            const collector = collectors.find(c => c.id === collectorId);

            // Free vehicle if assigned
            if (collector && collector.vehicleId) {
                const vehicle = vehicles.find(v => v.id === collector.vehicleId);
                if (vehicle) {
                    vehicle.available = true;
                }
            }

            // Remove collector from array
            collectors = collectors.filter(c => c.id !== collectorId);
            filteredCollectors = [...collectors];

            // Close modal
            $('#deleteCollectorModal').modal('hide');

            // Update table, stats and select options
            renderCollectorsTable();
            updateStats();
            loadSelectOptions();

            // Show success message
            Swal.fire({
                title: '¡Recolector Eliminado!',
                text: 'El recolector ha sido eliminado exitosamente',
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
