@extends('layouts.index')

@section('contenido')
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="welcome-title">¡Bienvenido, Super Administrador!</h1>
                    <p class="welcome-subtitle mb-0">
                        Gestiona eficientemente todo el sistema de reciclaje desde este panel de control
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="#" class="action-btn me-2">
                        <i class="fas fa-plus"></i>
                        Nueva Recolección
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-chart-line"></i>
                        Ver Reportes
                    </a>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <div class="card-icon clients">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="card-value" id="totalClients">1,247</h3>
                        <p class="card-label">Total de Clientes</p>
                        <div class="card-change positive">
                            <i class="fas fa-arrow-up me-1"></i>
                            +12% este mes
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <div class="card-icon collectors">
                            <i class="fas fa-user-hard-hat"></i>
                        </div>
                        <h3 class="card-value" id="totalCollectors">89</h3>
                        <p class="card-label">Total de Recolectores</p>
                        <div class="card-change positive">
                            <i class="fas fa-arrow-up me-1"></i>
                            +5% este mes
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <div class="card-icon materials">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h3 class="card-value" id="totalMaterials">15,432</h3>
                        <p class="card-label">Kg Materiales Recolectados</p>
                        <div class="card-change positive">
                            <i class="fas fa-arrow-up me-1"></i>
                            +18% este mes
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card dashboard-card h-100">
                    <div class="card-body">
                        <div class="card-icon routes">
                            <i class="fas fa-route"></i>
                        </div>
                        <h3 class="card-value" id="activeRoutes">24</h3>
                        <p class="card-label">Rutas Activas Hoy</p>
                        <div class="card-change negative">
                            <i class="fas fa-arrow-down me-1"></i>
                            -3% vs ayer
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="chart-container">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-chart-bar text-success me-2"></i>
                            Recolecciones por Mes
                        </h5>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-success btn-sm active">6M</button>
                            <button type="button" class="btn btn-outline-success btn-sm">1A</button>
                            <button type="button" class="btn btn-outline-success btn-sm">Todo</button>
                        </div>
                    </div>
                    <div class="chart-placeholder" id="chart-area">
                        <div class="text-center">
                            <i class="fas fa-chart-bar fa-3x mb-3"></i>
                            <div>Gráfico de Recolecciones Mensuales</div>
                            <small class="text-muted">Aquí se mostrará el gráfico interactivo</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-container">
                    <h5 class="mb-3 fw-bold">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Materiales por Tipo
                    </h5>
                    <div class="chart-placeholder" style="height: 250px;" id="pie-chart-area">
                        <div class="text-center">
                            <i class="fas fa-chart-pie fa-2x mb-2"></i>
                            <div>Distribución de Materiales</div>
                            <small class="text-muted">Gráfico circular</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Collections Table -->
        <div class="table-container">
            <h5 class="table-header">
                <i class="fas fa-clock me-2"></i>
                Últimas Recolecciones
            </h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Recolector</th>
                            <th>Materiales</th>
                            <th>Cantidad (Kg)</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="collectionsTableBody">
                        <!-- Table content will be loaded here -->
                    </tbody>
                </table>
            </div>
            <div class="p-3 text-center">
                <button class="btn btn-outline-success" onclick="loadMoreCollections()">
                    <i class="fas fa-plus me-2"></i>
                    Cargar Más Recolecciones
                </button>
            </div>
        </div>
@endsection

@section('js')
    <script>
        // Global variables
        let collectionsData = [];
        let currentPage = 1;
        const itemsPerPage = 10;

        // Initialize dashboard
        $(document).ready(function() {
            loadDashboardData();
            loadRecentCollections();
            setupEventListeners();
            updateDateTime();
            setInterval(updateDateTime, 60000); // Update every minute
        });

        // Setup event listeners
        function setupEventListeners() {
            // Mobile menu toggle
            $('#mobileMenuToggle').on('click', function() {
                $('#sidebar').toggleClass('show');
                $('#sidebarOverlay').toggleClass('show');
            });

            // Close sidebar when clicking overlay
            $('#sidebarOverlay').on('click', function() {
                $('#sidebar').removeClass('show');
                $('#sidebarOverlay').removeClass('show');
            });

            // Sidebar menu items
            // $('.sidebar-menu a').on('click', function(e) {
            //     e.preventDefault();
            //     $('.sidebar-menu a').removeClass('active');
            //     $(this).addClass('active');
            // });

            // Chart period buttons
            $('.btn-group .btn').on('click', function() {
                $('.btn-group .btn').removeClass('active');
                $(this).addClass('active');
                // Here you would reload chart data for the selected period
                updateChartData($(this).text());
            });
        }

        // Load dashboard data
        function loadDashboardData() {
            // Simulate loading with animation
            animateCounters();

            // Update cards with real-time data (simulated)
            setTimeout(() => {
                updateDashboardCards();
            }, 1000);
        }

        // Animate counters
        function animateCounters() {
            const counters = [
                { element: '#totalClients', target: 1247 },
                { element: '#totalCollectors', target: 89 },
                { element: '#totalMaterials', target: 15432 },
                { element: '#activeRoutes', target: 24 }
            ];

            counters.forEach(counter => {
                animateCounter(counter.element, counter.target);
            });
        }

        // Animate individual counter
        function animateCounter(element, target) {
            const $element = $(element);
            const duration = 2000;
            const steps = 60;
            const increment = target / steps;
            let current = 0;

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                $element.text(Math.floor(current).toLocaleString());
            }, duration / steps);
        }

        // Update dashboard cards
        function updateDashboardCards() {
            // Simulate real-time updates
            const updates = [
                { element: '#totalClients', value: 1247 + Math.floor(Math.random() * 10) },
                { element: '#totalCollectors', value: 89 + Math.floor(Math.random() * 3) },
                { element: '#totalMaterials', value: 15432 + Math.floor(Math.random() * 100) },
                { element: '#activeRoutes', value: 24 + Math.floor(Math.random() * 5) - 2 }
            ];

            updates.forEach(update => {
                $(update.element).text(update.value.toLocaleString());
            });
        }

        // Load recent collections
        function loadRecentCollections() {
            // Sample data
            collectionsData = [
                {
                    id: 'RC-2024-001',
                    client: 'Empresa Verde S.A.',
                    collector: 'Juan Pérez',
                    materials: 'Papel, Cartón',
                    quantity: 45.5,
                    date: '2024-01-15',
                    status: 'completed'
                },
                {
                    id: 'RC-2024-002',
                    client: 'Oficinas Central',
                    collector: 'María García',
                    materials: 'Plástico, Metal',
                    quantity: 32.8,
                    date: '2024-01-15',
                    status: 'in-progress'
                },
                {
                    id: 'RC-2024-003',
                    client: 'Restaurante El Buen Sabor',
                    collector: 'Carlos López',
                    materials: 'Orgánico, Vidrio',
                    quantity: 28.3,
                    date: '2024-01-14',
                    status: 'completed'
                },
                {
                    id: 'RC-2024-004',
                    client: 'Supermercado La Esquina',
                    collector: 'Ana Rodríguez',
                    materials: 'Cartón, Plástico',
                    quantity: 67.2,
                    date: '2024-01-14',
                    status: 'pending'
                },
                {
                    id: 'RC-2024-005',
                    client: 'Hotel Plaza Mayor',
                    collector: 'Luis Martínez',
                    materials: 'Papel, Vidrio, Metal',
                    quantity: 89.1,
                    date: '2024-01-13',
                    status: 'completed'
                },
                {
                    id: 'RC-2024-006',
                    client: 'Fábrica Textil Norte',
                    collector: 'Elena Sánchez',
                    materials: 'Textil, Plástico',
                    quantity: 156.7,
                    date: '2024-01-13',
                    status: 'completed'
                },
                {
                    id: 'RC-2024-007',
                    client: 'Centro Comercial Sur',
                    collector: 'Roberto Torres',
                    materials: 'Papel, Cartón, Plástico',
                    quantity: 234.5,
                    date: '2024-01-12',
                    status: 'in-progress'
                },
                {
                    id: 'RC-2024-008',
                    client: 'Universidad Nacional',
                    collector: 'Patricia Morales',
                    materials: 'Papel, Metal, Electrónicos',
                    quantity: 78.9,
                    date: '2024-01-12',
                    status: 'completed'
                }
            ];

            renderCollectionsTable();
        }

        // Render collections table
        function renderCollectionsTable() {
            const tbody = $('#collectionsTableBody');
            tbody.empty();

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, collectionsData.length);
            const pageData = collectionsData.slice(startIndex, endIndex);

            pageData.forEach(collection => {
                const statusClass = getStatusClass(collection.status);
                const statusText = getStatusText(collection.status);

                const row = `
                    <tr>
                        <td>
                            <span class="fw-bold text-primary">${collection.id}</span>
                        </td>
                        <td>
                            <div class="fw-semibold">${collection.client}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-2" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                    ${collection.collector.split(' ').map(n => n[0]).join('')}
                                </div>
                                ${collection.collector}
                            </div>
                        </td>
                        <td>
                            <span class="text-muted">${collection.materials}</span>
                        </td>
                        <td>
                            <span class="fw-bold">${collection.quantity} kg</span>
                        </td>
                        <td>
                            <span class="text-muted">${formatDate(collection.date)}</span>
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">${statusText}</span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewCollection('${collection.id}')" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="editCollection('${collection.id}')" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCollection('${collection.id}')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        }

        // Get status class
        function getStatusClass(status) {
            const classes = {
                'completed': 'status-completed',
                'pending': 'status-pending',
                'in-progress': 'status-in-progress'
            };
            return classes[status] || 'status-pending';
        }

        // Get status text
        function getStatusText(status) {
            const texts = {
                'completed': 'Completada',
                'pending': 'Pendiente',
                'in-progress': 'En Proceso'
            };
            return texts[status] || 'Desconocido';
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

        // Load more collections
        function loadMoreCollections() {
            currentPage++;
            renderCollectionsTable();

            // Hide button if no more data
            if (currentPage * itemsPerPage >= collectionsData.length) {
                $('.btn-outline-success').hide();
            }
        }

        // Navigation functions
        function navigateTo(section) {
            console.log(`Navigating to: ${section}`);
            // Here you would implement actual navigation
            // For now, just show a message
            showNotification(`Navegando a ${section}...`, 'info');
        }

        // Collection actions
        function viewCollection(id) {
            showNotification(`Viendo detalles de recolección: ${id}`, 'info');
        }

        function editCollection(id) {
            showNotification(`Editando recolección: ${id}`, 'info');
        }

        function deleteCollection(id) {
            if (confirm(`¿Está seguro de eliminar la recolección ${id}?`)) {
                collectionsData = collectionsData.filter(c => c.id !== id);
                renderCollectionsTable();
                showNotification(`Recolección ${id} eliminada`, 'success');
            }
        }

        // Update chart data
        function updateChartData(period) {
            console.log(`Updating chart for period: ${period}`);
            showNotification(`Actualizando gráfico para período: ${period}`, 'info');
        }

        // Update date and time
        function updateDateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-ES', {
                hour: '2-digit',
                minute: '2-digit'
            });
            const dateString = now.toLocaleDateString('es-ES', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            // You can add a date/time display element if needed
            console.log(`Current time: ${timeString} - ${dateString}`);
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

        // Simulate real-time updates
        setInterval(() => {
            updateDashboardCards();
        }, 30000); // Update every 30 seconds
    </script>
@endsection
