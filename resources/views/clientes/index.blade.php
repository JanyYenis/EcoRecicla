@extends('layouts.index')

@section('css')
    {{-- <style>
        /* Navbar Styles */
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 2rem;
            color: var(--light-green);
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: white;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--light-green);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark-green);
            font-weight: 600;
        }

        /* Sidebar Styles */
        .sidebar {
            background: var(--sidebar-bg);
            min-height: calc(100vh - 76px);
            box-shadow: 2px 0 4px rgba(0,0,0,0.1);
            padding: 1.5rem 0;
            position: fixed;
            top: 76px;
            left: 0;
            width: 280px;
            z-index: 1000;
            transition: transform 0.3s ease;

            overflow-y: auto; /* Scroll vertical automático */
            height: 90vh; /* Altura completa de la ventana */
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: #6c757d;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 0;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--light-green), rgba(40, 167, 69, 0.1));
            color: var(--dark-green);
            border-right: 4px solid var(--primary-green);
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .user-info span {
                display: none;
            }
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            padding: 0.5rem;
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            transition: margin-left 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }
    </style> --}}
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-users"></i>
                    Gestión de Clientes
                </h1>
                <p class="welcome-subtitle mb-0">
                    Administra y gestiona todos los clientes del sistema de reciclaje
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" type="button" class="action-btn me-2" data-bs-toggle="modal" data-bs-target="#addClientModal">
                    <i class="fas fa-plus"></i>
                    Agregar Cliente
                </a>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4">
        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="totalClients">0</h3>
                    <p class="stats-label">Total Clientes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="activeClients">0</h3>
                    <p class="stats-label">Clientes Activos</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="newClientsMonth">0</h3>
                    <p class="stats-label">Nuevos Este Mes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3 class="stats-number" id="totalCollections">0</h3>
                    <p class="stats-label">Total Recolecciones</p>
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
                        <input type="text" class="form-control search-input border-start-0" placeholder="Buscar clientes por nombre, documento o email..." id="searchInput">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterSelect">
                        <option value="">Todos los clientes</option>
                        <option value="active">Clientes activos</option>
                        <option value="inactive">Clientes inactivos</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        <span id="clientCount">0</span> clientes encontrados
                    </div>
                </div>
            </div>
        </div>

        <!-- Clients Table -->
        <div class="main-card">
            <div class="card-header-custom">
                <h5 class="card-title">
                    <i class="fas fa-list me-2"></i>
                    Lista de Clientes
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped" id="clientsTable">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Nombre Completo</th>
                                <th width="15%">Documento</th>
                                <th width="15%">Teléfono</th>
                                <th width="20%">Dirección</th>
                                <th width="15%">Email</th>
                                <th width="5%">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="clientsTableBody">
                            <!-- Table content will be loaded here -->
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div class="empty-state d-none" id="emptyState">
                    <i class="fas fa-users"></i>
                    <h5>No hay clientes registrados</h5>
                    <p class="mb-0">Comienza agregando tu primer cliente al sistema</p>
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
    @component('clientes.modals.crear')
    @endcomponent
    @component('clientes.modals.editar')
    @endcomponent
    @component('clientes.modals.eliminar')
    @endcomponent
@endsection

@section('js')
    <script>
        // Global variables
        let clients = [];
        let filteredClients = [];
        let currentPage = 1;
        const itemsPerPage = 10;
        let nextId = 1;

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            renderClientsTable();
            updateStats();
        });

        // Load sample data
        function loadSampleData() {
            clients = [
                {
                    id: 1,
                    fullName: 'María Elena González Rodríguez',
                    document: '12345678',
                    phone: '+57 300 123 4567',
                    address: 'Calle 123 #45-67, Barrio Centro, Bogotá',
                    email: 'maria.gonzalez@email.com',
                    status: 'active',
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    fullName: 'Carlos Alberto Martínez López',
                    document: '87654321',
                    phone: '+57 301 987 6543',
                    address: 'Carrera 45 #12-34, Barrio Norte, Medellín',
                    email: 'carlos.martinez@email.com',
                    status: 'active',
                    createdAt: '2024-01-10'
                },
                {
                    id: 3,
                    fullName: 'Ana Sofía Ramírez Torres',
                    document: '11223344',
                    phone: '+57 302 456 7890',
                    address: 'Avenida 80 #23-45, Barrio Sur, Cali',
                    email: 'ana.ramirez@email.com',
                    status: 'active',
                    createdAt: '2024-01-08'
                },
                {
                    id: 4,
                    fullName: 'Luis Fernando Herrera Castro',
                    document: '55667788',
                    phone: '+57 303 789 0123',
                    address: 'Calle 67 #89-12, Barrio Este, Barranquilla',
                    email: 'luis.herrera@email.com',
                    status: 'active',
                    createdAt: '2024-01-05'
                },
                {
                    id: 5,
                    fullName: 'Patricia Isabel Moreno Díaz',
                    document: '99887766',
                    phone: '+57 304 012 3456',
                    address: 'Transversal 34 #56-78, Barrio Oeste, Cartagena',
                    email: 'patricia.moreno@email.com',
                    status: 'active',
                    createdAt: '2024-01-03'
                },
                {
                    id: 6,
                    fullName: 'Roberto Carlos Jiménez Vargas',
                    document: '44556677',
                    phone: '+57 305 345 6789',
                    address: 'Diagonal 78 #90-12, Barrio Central, Bucaramanga',
                    email: 'roberto.jimenez@email.com',
                    status: 'active',
                    createdAt: '2024-01-01'
                },
                {
                    id: 7,
                    fullName: 'Carmen Rosa Delgado Peña',
                    document: '33445566',
                    phone: '+57 306 678 9012',
                    address: 'Calle 90 #12-34, Barrio Nuevo, Pereira',
                    email: 'carmen.delgado@email.com',
                    status: 'active',
                    createdAt: '2023-12-28'
                },
                {
                    id: 8,
                    fullName: 'Andrés Felipe Sánchez Ruiz',
                    document: '22334455',
                    phone: '+57 307 901 2345',
                    address: 'Carrera 12 #34-56, Barrio Industrial, Manizales',
                    email: 'andres.sanchez@email.com',
                    status: 'active',
                    createdAt: '2023-12-25'
                }
            ];

            nextId = Math.max(...clients.map(c => c.id)) + 1;
            filteredClients = [...clients];
        }

        // Setup event listeners
        function setupEventListeners() {
            $('#searchInput').on('input', function() {
                filterClients();
            });

            $('#filterSelect').on('change', function() {
                filterClients();
            });

            // Form validation
            $('#addClientForm').on('submit', function(e) {
                e.preventDefault();
                saveClient();
            });

            $('#editClientForm').on('submit', function(e) {
                e.preventDefault();
                updateClient();
            });
        }

        // Filter clients
        function filterClients() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const statusFilter = $('#filterSelect').val();

            filteredClients = clients.filter(client => {
                const matchesSearch = client.fullName.toLowerCase().includes(searchTerm) ||
                                    client.document.includes(searchTerm) ||
                                    client.email.toLowerCase().includes(searchTerm);

                const matchesStatus = !statusFilter || client.status === statusFilter;

                return matchesSearch && matchesStatus;
            });

            currentPage = 1;
            renderClientsTable();
        }

        // Render clients table
        function renderClientsTable() {
            const tbody = $('#clientsTableBody');
            const emptyState = $('#emptyState');

            if (filteredClients.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                $('#clientCount').text('0');
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredClients.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredClients.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((client, index) => {
                const row = `
                    <tr>
                        <td>${startIndex + index + 1}</td>
                        <td>
                            <div class="fw-semibold">${client.fullName}</div>
                            <small class="text-muted">Cliente desde ${formatDate(client.createdAt)}</small>
                        </td>
                        <td>
                            <span class="fw-medium">${client.document}</span>
                        </td>
                        <td>
                            <span class="text-muted">${client.phone}</span>
                        </td>
                        <td>
                            <span class="text-muted" title="${client.address}">
                                ${client.address.length > 30 ? client.address.substring(0, 30) + '...' : client.address}
                            </span>
                        </td>
                        <td>
                            <span class="text-muted">${client.email}</span>
                        </td>
                        <td>
                            <div class="d-flex">
                                <button type="button" class="btn-action btn-edit" onclick="editClient(${client.id})" title="Editar cliente">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="deleteClient(${client.id})" title="Eliminar cliente">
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
            $('#clientCount').text(totalItems);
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
            const totalPages = Math.ceil(filteredClients.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderClientsTable();
        }

        // Update stats
        function updateStats() {
            const totalClients = clients.length;
            const activeClients = clients.filter(c => c.status === 'active').length;
            const newClientsMonth = clients.filter(c => {
                const clientDate = new Date(c.createdAt);
                const currentDate = new Date();
                return clientDate.getMonth() === currentDate.getMonth() &&
                       clientDate.getFullYear() === currentDate.getFullYear();
            }).length;
            const totalCollections = Math.floor(Math.random() * 500) + 100; // Simulated

            // Animate counters
            animateCounter('#totalClients', totalClients);
            animateCounter('#activeClients', activeClients);
            animateCounter('#newClientsMonth', newClientsMonth);
            animateCounter('#totalCollections', totalCollections);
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

        // Save client
        function saveClient() {
            const fullName = $('#addFullName').val().trim();
            const document = $('#addDocument').val().trim();
            const phone = $('#addPhone').val().trim();
            const address = $('#addAddress').val().trim();
            const email = $('#addEmail').val().trim();

            // Validation
            if (!fullName || !document || !phone || !address || !email) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos son obligatorios',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if document already exists
            if (clients.some(c => c.document === document)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe un cliente con este documento',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if email already exists
            if (clients.some(c => c.email === email)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe un cliente con este email',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Create new client
            const newClient = {
                id: nextId++,
                fullName: fullName,
                document: document,
                phone: phone,
                address: address,
                email: email,
                status: 'active',
                createdAt: new Date().toISOString().split('T')[0]
            };

            clients.push(newClient);
            filteredClients = [...clients];

            // Close modal and reset form
            $('#addClientModal').modal('hide');
            $('#addClientForm')[0].reset();

            // Update table and stats
            renderClientsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Cliente Agregado!',
                text: 'El cliente ha sido registrado exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Edit client
        function editClient(clientId) {
            const client = clients.find(c => c.id === clientId);
            if (!client) return;

            // Populate form
            $('#editClientId').val(client.id);
            $('#editFullName').val(client.fullName);
            $('#editDocument').val(client.document);
            $('#editPhone').val(client.phone);
            $('#editAddress').val(client.address);
            $('#editEmail').val(client.email);

            // Show modal
            $('#editClientModal').modal('show');
        }

        // Update client
        function updateClient() {
            const clientId = parseInt($('#editClientId').val());
            const fullName = $('#editFullName').val().trim();
            const document = $('#editDocument').val().trim();
            const phone = $('#editPhone').val().trim();
            const address = $('#editAddress').val().trim();
            const email = $('#editEmail').val().trim();

            // Validation
            if (!fullName || !document || !phone || !address || !email) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos son obligatorios',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if document already exists (excluding current client)
            if (clients.some(c => c.document === document && c.id !== clientId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otro cliente con este documento',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if email already exists (excluding current client)
            if (clients.some(c => c.email === email && c.id !== clientId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otro cliente con este email',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update client
            const clientIndex = clients.findIndex(c => c.id === clientId);
            if (clientIndex !== -1) {
                clients[clientIndex] = {
                    ...clients[clientIndex],
                    fullName: fullName,
                    document: document,
                    phone: phone,
                    address: address,
                    email: email
                };

                filteredClients = [...clients];

                // Close modal and reset form
                $('#editClientModal').modal('hide');
                $('#editClientForm')[0].reset();

                // Update table
                renderClientsTable();

                // Show success message
                Swal.fire({
                    title: '¡Cliente Actualizado!',
                    text: 'Los datos del cliente han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#007bff',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // Delete client
        function deleteClient(clientId) {
            const client = clients.find(c => c.id === clientId);
            if (!client) return;

            // Populate delete modal
            $('#deleteClientId').val(client.id);
            $('#deleteClientName').text(client.fullName);
            $('#deleteClientDocument').text(`Documento: ${client.document}`);

            // Show modal
            $('#deleteClientModal').modal('show');
        }

        // Confirm delete client
        function confirmDeleteClient() {
            const clientId = parseInt($('#deleteClientId').val());

            // Remove client from array
            clients = clients.filter(c => c.id !== clientId);
            filteredClients = [...clients];

            // Close modal
            $('#deleteClientModal').modal('hide');

            // Update table and stats
            renderClientsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Cliente Eliminado!',
                text: 'El cliente ha sido eliminado exitosamente',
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
