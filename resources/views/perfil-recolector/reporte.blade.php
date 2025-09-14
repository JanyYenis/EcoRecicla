@extends('layouts.index')

@section('css')
    <style>
        /* Filters Section */
        .filters-section {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
        }

        .filters-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-filter {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            border: none;
            color: white;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-filter:hover {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
            transform: translateY(-1px);
        }

        .btn-clear {
            background: var(--gray-200);
            border: none;
            color: var(--gray-600);
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-clear:hover {
            background: var(--gray-300);
            color: var(--gray-800);
        }

        /* Statistics Cards */
        .stats-card {
            background: var(--white);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stats-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin: 0 auto 1rem;
        }

        .stats-icon.collected {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
        }

        .stats-icon.value {
            background: linear-gradient(135deg, var(--blue), #0056b3);
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            color: var(--gray-800);
        }

        .stats-label {
            color: var(--gray-600);
            font-weight: 500;
            margin-top: 0.5rem;
            font-size: 0.9rem;
        }

        .stats-change {
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }

        .stats-change.positive {
            color: var(--primary-green);
        }

        .stats-change.negative {
            color: var(--red);
        }

        /* Reports Table */
        .reports-section {
            background: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .reports-header {
            background: var(--gray-100);
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .reports-title {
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
            background-color: rgba(255, 193, 7, 0.1);
            color: #856404;
            border: 1px solid rgba(255, 193, 7, 0.2);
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

        /* History Section */
        .history-section {
            background: var(--white);
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .history-header {
            background: var(--gray-100);
            padding: 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .history-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .history-item {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .history-item:hover {
            background-color: rgba(40, 167, 69, 0.05);
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .history-item-title {
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
        }

        .history-item-details {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .filters-section {
                padding: 1.5rem;
            }

            .stats-card {
                margin-bottom: 1rem;
            }

            .status-badge {
                font-size: 0.65rem;
                padding: 0.3rem 0.6rem;
            }

            .history-item-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: var(--gray-600);
        }

        .detail-value {
            font-weight: 600;
            color: var(--gray-800);
        }
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-chart-bar"></i>
                    Mis Reportes
                </h1>
                <p class="welcome-subtitle mb-0">
                    Consulta el historial y estadísticas de tus recolecciones
                </p>
            </div>
        </div>
    </div>

    <!-- Basic Filters -->
    <div class="filters-section">
        <h3 class="filters-title">
            <i class="fas fa-filter"></i>
            Filtros
        </h3>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="startDate" class="form-label">
                    <i class="fas fa-calendar-alt"></i>
                    Fecha Inicial
                </label>
                <input type="date" class="form-control" id="startDate">
            </div>
            <div class="col-md-4">
                <label for="endDate" class="form-label">
                    <i class="fas fa-calendar-alt"></i>
                    Fecha Final
                </label>
                <input type="date" class="form-control" id="endDate">
            </div>
            <div class="col-md-4">
                <label for="materialFilter" class="form-label">
                    <i class="fas fa-recycle"></i>
                    Tipo de Material
                </label>
                <select class="form-select" id="materialFilter">
                    <option value="">Todos los materiales</option>
                    <option value="plastico">Plástico</option>
                    <option value="papel">Papel</option>
                    <option value="vidrio">Vidrio</option>
                    <option value="metal">Metal</option>
                    <option value="organico">Orgánico</option>
                </select>
            </div>
            <div class="col-12 d-flex gap-2">
                <button type="button" class="btn-filter flex-fill" onclick="applyFilters()">
                    <i class="fas fa-search"></i>
                    Aplicar Filtros
                </button>
                <button type="button" class="btn-clear" onclick="clearFilters()">
                    <i class="fas fa-times"></i>
                    Limpiar
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stats-card">
                <div class="stats-icon collected">
                    <i class="fas fa-truck-loading"></i>
                </div>
                <h3 class="stats-number" id="totalCollected">1,250</h3>
                <p class="stats-label">Total Materiales Recolectados (kg)</p>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +8.5% vs mes anterior
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stats-card">
                <div class="stats-icon value">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3 class="stats-number" id="totalValue">$2,450,000</h3>
                <p class="stats-label">Total Entregado en Valor</p>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +12.3% vs mes anterior
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="reports-section">
        <div class="reports-header">
            <h3 class="reports-title">
                <i class="fas fa-table"></i>
                Detalle de Mis Recolecciones
            </h3>
        </div>
        <div class="table-responsive">
            <table class="table" id="reportsTable">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Material</th>
                        <th>Cantidad (kg)</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="reportsTableBody">
                    <!-- Table content will be loaded here -->
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div class="empty-state d-none" id="emptyState">
            <i class="fas fa-chart-line"></i>
            <h5>No hay datos para mostrar</h5>
            <p class="mb-0">Ajusta los filtros para ver tus reportes</p>
        </div>
    </div>

    <!-- Collection History -->
    <div class="history-section">
        <div class="history-header">
            <h3 class="history-title">
                <i class="fas fa-history"></i>
                Histórico de Recolecciones
            </h3>
        </div>
        <div id="historyContent">
            <!-- History items will be loaded here -->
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
    <!-- Detail Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel">
                        <i class="fas fa-info-circle"></i>
                        Detalle de Recolección
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="detailContent">
                        <!-- Detail content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        // Global variables
        let reportsData = [];
        let historyData = [];
        let filteredData = [];
        let currentPage = 1;
        const itemsPerPage = 10;

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            renderReportsTable();
            renderHistory();
            updateStatistics();

            // Set default date range (last 30 days)
            const today = new Date();
            const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));

            $('#endDate').val(today.toISOString().split('T')[0]);
            $('#startDate').val(thirtyDaysAgo.toISOString().split('T')[0]);
        });

        // Load sample data
        function loadSampleData() {
            // Sample reports data for current collector (Juan Pérez)
            reportsData = [
                {
                    id: 1,
                    date: '2024-01-15',
                    client: 'Empresa Verde S.A.',
                    clientId: 1,
                    material: 'Plástico PET',
                    materialType: 'plastico',
                    quantity: 150,
                    unitPrice: 1200,
                    total: 180000,
                    status: 'completed'
                },
                {
                    id: 2,
                    date: '2024-01-17',
                    client: 'Empresa Verde S.A.',
                    clientId: 1,
                    material: 'Cartón Corrugado',
                    materialType: 'papel',
                    quantity: 300,
                    unitPrice: 700,
                    total: 210000,
                    status: 'completed'
                },
                {
                    id: 3,
                    date: '2024-01-19',
                    client: 'Empresa Verde S.A.',
                    clientId: 1,
                    material: 'Chatarra de Hierro',
                    materialType: 'metal',
                    quantity: 400,
                    unitPrice: 900,
                    total: 360000,
                    status: 'completed'
                },
                {
                    id: 4,
                    date: '2024-01-20',
                    client: 'Reciclajes del Norte',
                    clientId: 2,
                    material: 'Vidrio Transparente',
                    materialType: 'vidrio',
                    quantity: 120,
                    unitPrice: 600,
                    total: 72000,
                    status: 'completed'
                },
                {
                    id: 5,
                    date: '2024-01-22',
                    client: 'EcoSoluciones Ltda.',
                    clientId: 3,
                    material: 'Plástico HDPE',
                    materialType: 'plastico',
                    quantity: 180,
                    unitPrice: 1100,
                    total: 198000,
                    status: 'completed'
                },
                {
                    id: 6,
                    date: '2024-01-24',
                    client: 'Materiales Sostenibles',
                    clientId: 4,
                    material: 'Papel Blanco',
                    materialType: 'papel',
                    quantity: 160,
                    unitPrice: 850,
                    total: 136000,
                    status: 'completed'
                }
            ];

            // Sample history data
            historyData = [
                {
                    id: 1,
                    date: '2024-01-25',
                    client: 'Empresa Verde S.A.',
                    status: 'pending',
                    materials: 'Plástico PET, Cartón',
                    scheduledTime: '09:00 AM'
                },
                {
                    id: 2,
                    date: '2024-01-25',
                    client: 'Reciclajes del Norte',
                    status: 'in-progress',
                    materials: 'Vidrio, Metal',
                    scheduledTime: '11:30 AM'
                },
                {
                    id: 3,
                    date: '2024-01-24',
                    client: 'EcoSoluciones Ltda.',
                    status: 'completed',
                    materials: 'Papel, Orgánico',
                    scheduledTime: '14:00 PM'
                },
                {
                    id: 4,
                    date: '2024-01-24',
                    client: 'Materiales Sostenibles',
                    status: 'completed',
                    materials: 'Plástico HDPE',
                    scheduledTime: '16:30 PM'
                },
                {
                    id: 5,
                    date: '2024-01-23',
                    client: 'Empresa Verde S.A.',
                    status: 'completed',
                    materials: 'Metal, Vidrio',
                    scheduledTime: '10:15 AM'
                }
            ];

            filteredData = [...reportsData];
        }

        // Setup event listeners
        function setupEventListeners() {
            // Filter change events
            $('#startDate, #endDate, #materialFilter').on('change', function() {
                // Auto-apply filters when changed
                applyFilters();
            });
        }

        // Apply filters
        function applyFilters() {
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();
            const materialType = $('#materialFilter').val();

            filteredData = reportsData.filter(item => {
                const matchesDate = (!startDate || item.date >= startDate) &&
                                  (!endDate || item.date <= endDate);
                const matchesMaterial = !materialType || item.materialType === materialType;

                return matchesDate && matchesMaterial;
            });

            currentPage = 1;
            renderReportsTable();
            updateStatistics();

            // Show loading effect
            showLoadingEffect();
        }

        // Clear filters
        function clearFilters() {
            $('#startDate, #endDate').val('');
            $('#materialFilter').val('');

            filteredData = [...reportsData];
            currentPage = 1;
            renderReportsTable();
            updateStatistics();

            showNotification('Filtros limpiados exitosamente', 'success');
        }

        // Render reports table
        function renderReportsTable() {
            const tbody = $('#reportsTableBody');
            const emptyState = $('#emptyState');

            if (filteredData.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredData.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredData.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((item, index) => {
                const row = `
                    <tr>
                        <td>
                            <strong>${formatDate(item.date)}</strong>
                        </td>
                        <td>
                            <i class="fas fa-building me-2 text-info"></i>
                            ${item.client}
                        </td>
                        <td>
                            <i class="fas fa-recycle me-2 text-success"></i>
                            ${item.material}
                        </td>
                        <td>
                            <strong>${item.quantity.toLocaleString('es-CO')}</strong>
                        </td>
                        <td>
                            <span class="text-success fw-bold">
                                $${item.unitPrice.toLocaleString('es-CO')}
                            </span>
                        </td>
                        <td>
                            <span class="text-primary fw-bold">
                                $${item.total.toLocaleString('es-CO')}
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="showDetail(${item.id})">
                                <i class="fas fa-eye"></i>
                                Ver
                            </button>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });

            // Update pagination info
            updatePaginationInfo(startIndex + 1, endIndex, totalItems);
            renderPagination(totalPages);
        }

        // Render history
        function renderHistory() {
            const historyContent = $('#historyContent');
            historyContent.empty();

            historyData.forEach(item => {
                const statusClass = getStatusClass(item.status);
                const statusText = getStatusText(item.status);
                const statusIcon = getStatusIcon(item.status);

                const historyItem = `
                    <div class="history-item">
                        <div class="history-item-header">
                            <h6 class="history-item-title">${item.client}</h6>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </div>
                        <div class="history-item-details">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <i class="fas fa-calendar me-1"></i>
                                    ${formatDate(item.date)}
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-clock me-1"></i>
                                    ${item.scheduledTime}
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-recycle me-1"></i>
                                    ${item.materials}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                historyContent.append(historyItem);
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

        // Update statistics
        function updateStatistics() {
            const totalCollected = filteredData.reduce((sum, item) => sum + item.quantity, 0);
            const totalValue = filteredData.reduce((sum, item) => sum + item.total, 0);

            // Animate counters
            animateCounter('#totalCollected', totalCollected);
            animateCounter('#totalValue', totalValue, true);
        }

        // Animate counter
        function animateCounter(element, target, isCurrency = false) {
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

                if (isCurrency) {
                    $element.text('$' + Math.floor(current).toLocaleString('es-CO'));
                } else {
                    $element.text(Math.floor(current).toLocaleString('es-CO'));
                }
            }, duration / steps);
        }

        // Show detail modal
        function showDetail(itemId) {
            const item = reportsData.find(r => r.id === itemId);
            if (!item) return;

            const detailContent = `
                <div class="detail-item">
                    <span class="detail-label">Fecha:</span>
                    <span class="detail-value">${formatDate(item.date)}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Cliente:</span>
                    <span class="detail-value">${item.client}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Material:</span>
                    <span class="detail-value">${item.material}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Cantidad:</span>
                    <span class="detail-value">${item.quantity} kg</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Precio Unitario:</span>
                    <span class="detail-value">$${item.unitPrice.toLocaleString('es-CO')}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Total:</span>
                    <span class="detail-value text-primary fw-bold">$${item.total.toLocaleString('es-CO')}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Estado:</span>
                    <span class="detail-value">
                        <span class="status-badge status-completed">
                            <i class="fas fa-check-circle"></i>
                            Completada
                        </span>
                    </span>
                </div>
            `;

            $('#detailContent').html(detailContent);
            $('#detailModal').modal('show');
        }

        // Show loading effect
        function showLoadingEffect() {
            const originalContent = $('#reportsTableBody').html();
            $('#reportsTableBody').html(`
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="loading-spinner me-2"></div>
                        Cargando datos...
                    </td>
                </tr>
            `);

            setTimeout(() => {
                renderReportsTable();
            }, 1000);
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
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderReportsTable();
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
    </script>
@endsection
