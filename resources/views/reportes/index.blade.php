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

        .stats-icon.delivered {
            background: linear-gradient(135deg, var(--blue), #0056b3);
        }

        .stats-icon.difference {
            background: linear-gradient(135deg, var(--orange), #e07b00);
        }

        .stats-icon.value {
            background: linear-gradient(135deg, var(--purple), #5a2d91);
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
            display: flex;
            justify-content: between;
            align-items: center;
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

        .export-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-export {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-export.pdf {
            background: rgba(220, 53, 69, 0.1);
            color: var(--red);
        }

        .btn-export.pdf:hover {
            background: var(--red);
            color: white;
        }

        .btn-export.excel {
            background: rgba(40, 167, 69, 0.1);
            color: var(--primary-green);
        }

        .btn-export.excel:hover {
            background: var(--primary-green);
            color: white;
        }

        /* Charts Section */
        .charts-section {
            margin-bottom: 2rem;
        }

        .chart-card {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            height: 400px;
            display: flex;
            flex-direction: column;
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chart-placeholder {
            flex: 1;
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1));
            border: 2px dashed var(--gray-300);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            font-size: 1.1rem;
            text-align: center;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .filters-section {
                padding: 1.5rem;
            }

            .stats-card {
                margin-bottom: 1rem;
            }

            .export-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-export {
                justify-content: center;
            }

            .chart-card {
                height: 300px;
                padding: 1.5rem;
            }
        }
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-chart-line"></i>
                    Reportes Generales
                </h1>
                <p class="welcome-subtitle mb-0">
                    Análisis completo de recolecciones, materiales y rendimiento del sistema
                </p>
            </div>
        </div>
    </div>

    <!-- Advanced Filters -->
    <div class="filters-section">
        <h3 class="filters-title">
            <i class="fas fa-filter"></i>
            Filtros Avanzados
        </h3>
        <div class="row g-3">
            <div class="col-md-3">
                <label for="startDate" class="form-label">
                    <i class="fas fa-calendar-alt"></i>
                    Fecha Inicial
                </label>
                <input type="date" class="form-control" id="startDate">
            </div>
            <div class="col-md-3">
                <label for="endDate" class="form-label">
                    <i class="fas fa-calendar-alt"></i>
                    Fecha Final
                </label>
                <input type="date" class="form-control" id="endDate">
            </div>
            <div class="col-md-3">
                <label for="collectorFilter" class="form-label">
                    <i class="fas fa-user-hard-hat"></i>
                    Recolector
                </label>
                <select class="form-select" id="collectorFilter">
                    <option value="">Todos los recolectores</option>
                    <option value="1">Juan Pérez</option>
                    <option value="2">María González</option>
                    <option value="3">Carlos Rodríguez</option>
                    <option value="4">Ana Martínez</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="clientFilter" class="form-label">
                    <i class="fas fa-building"></i>
                    Cliente
                </label>
                <select class="form-select" id="clientFilter">
                    <option value="">Todos los clientes</option>
                    <option value="1">Empresa Verde S.A.</option>
                    <option value="2">Reciclajes del Norte</option>
                    <option value="3">EcoSoluciones Ltda.</option>
                    <option value="4">Materiales Sostenibles</option>
                </select>
            </div>
            <div class="col-md-6">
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
            <div class="col-md-6 d-flex align-items-end">
                <div class="d-flex gap-2 w-100">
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
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon collected">
                    <i class="fas fa-truck-loading"></i>
                </div>
                <h3 class="stats-number" id="totalCollected">2,450</h3>
                <p class="stats-label">Total Materiales Recolectados (kg)</p>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +12.5% vs mes anterior
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon delivered">
                    <i class="fas fa-warehouse"></i>
                </div>
                <h3 class="stats-number" id="totalDelivered">2,380</h3>
                <p class="stats-label">Total Entregado a Bodega (kg)</p>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +10.8% vs mes anterior
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon difference">
                    <i class="fas fa-balance-scale"></i>
                </div>
                <h3 class="stats-number" id="totalDifference">70</h3>
                <p class="stats-label">Diferencia (kg)</p>
                <div class="stats-change negative">
                    <i class="fas fa-arrow-down"></i>
                    2.9% de pérdida
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon value">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3 class="stats-number" id="totalValue">$4,850,000</h3>
                <p class="stats-label">Valor Económico Total</p>
                <div class="stats-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +15.2% vs mes anterior
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-section">
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="chart-card">
                    <h3 class="chart-title">
                        <i class="fas fa-chart-pie"></i>
                        Materiales Recolectados por Tipo
                    </h3>
                    <div class="chart-placeholder" id="chartMaterials">
                        <div>
                            <i class="fas fa-chart-pie fa-3x mb-3"></i>
                            <p class="mb-0">Gráfica de materiales se cargará aquí</p>
                            <small class="text-muted">Integración con Chart.js pendiente</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="chart-card">
                    <h3 class="chart-title">
                        <i class="fas fa-chart-bar"></i>
                        Comparativo: Recolectado vs Entregado
                    </h3>
                    <div class="chart-placeholder" id="chartComparative">
                        <div>
                            <i class="fas fa-chart-bar fa-3x mb-3"></i>
                            <p class="mb-0">Gráfica comparativa se cargará aquí</p>
                            <small class="text-muted">Integración con Chart.js pendiente</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="reports-section">
        <div class="reports-header">
            <h3 class="reports-title">
                <i class="fas fa-table"></i>
                Detalle de Recolecciones
            </h3>
            <div class="export-buttons">
                <button type="button" class="btn-export pdf" onclick="exportToPDF()">
                    <i class="fas fa-file-pdf"></i>
                    Exportar PDF
                </button>
                <button type="button" class="btn-export excel" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i>
                    Exportar Excel
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table" id="reportsTable">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Recolector</th>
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
            <p class="mb-0">Ajusta los filtros para ver los reportes</p>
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
        let filteredData = [];
        let currentPage = 1;
        const itemsPerPage = 10;

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            renderReportsTable();
            updateStatistics();

            // Set default date range (last 30 days)
            const today = new Date();
            const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));

            $('#endDate').val(today.toISOString().split('T')[0]);
            $('#startDate').val(thirtyDaysAgo.toISOString().split('T')[0]);
        });

        // Load sample data
        function loadSampleData() {
            reportsData = [
                {
                    id: 1,
                    date: '2024-01-15',
                    collector: 'Juan Pérez',
                    collectorId: 1,
                    client: 'Empresa Verde S.A.',
                    clientId: 1,
                    material: 'Plástico PET',
                    materialType: 'plastico',
                    quantity: 150,
                    unitPrice: 1200,
                    total: 180000,
                    delivered: 148,
                    status: 'completed'
                },
                {
                    id: 2,
                    date: '2024-01-15',
                    collector: 'María González',
                    collectorId: 2,
                    client: 'Reciclajes del Norte',
                    clientId: 2,
                    material: 'Papel Periódico',
                    materialType: 'papel',
                    quantity: 200,
                    unitPrice: 800,
                    total: 160000,
                    delivered: 195,
                    status: 'completed'
                },
                {
                    id: 3,
                    date: '2024-01-16',
                    collector: 'Carlos Rodríguez',
                    collectorId: 3,
                    client: 'EcoSoluciones Ltda.',
                    clientId: 3,
                    material: 'Vidrio Transparente',
                    materialType: 'vidrio',
                    quantity: 120,
                    unitPrice: 600,
                    total: 72000,
                    delivered: 118,
                    status: 'completed'
                },
                {
                    id: 4,
                    date: '2024-01-16',
                    collector: 'Ana Martínez',
                    collectorId: 4,
                    client: 'Materiales Sostenibles',
                    clientId: 4,
                    material: 'Latas de Aluminio',
                    materialType: 'metal',
                    quantity: 80,
                    unitPrice: 2500,
                    total: 200000,
                    delivered: 78,
                    status: 'completed'
                },
                {
                    id: 5,
                    date: '2024-01-17',
                    collector: 'Juan Pérez',
                    collectorId: 1,
                    client: 'Empresa Verde S.A.',
                    clientId: 1,
                    material: 'Cartón Corrugado',
                    materialType: 'papel',
                    quantity: 300,
                    unitPrice: 700,
                    total: 210000,
                    delivered: 295,
                    status: 'completed'
                },
                {
                    id: 6,
                    date: '2024-01-17',
                    collector: 'María González',
                    collectorId: 2,
                    client: 'Reciclajes del Norte',
                    clientId: 2,
                    material: 'Residuos Orgánicos',
                    materialType: 'organico',
                    quantity: 250,
                    unitPrice: 400,
                    total: 100000,
                    delivered: 248,
                    status: 'completed'
                },
                {
                    id: 7,
                    date: '2024-01-18',
                    collector: 'Carlos Rodríguez',
                    collectorId: 3,
                    client: 'EcoSoluciones Ltda.',
                    clientId: 3,
                    material: 'Plástico HDPE',
                    materialType: 'plastico',
                    quantity: 180,
                    unitPrice: 1100,
                    total: 198000,
                    delivered: 175,
                    status: 'completed'
                },
                {
                    id: 8,
                    date: '2024-01-18',
                    collector: 'Ana Martínez',
                    collectorId: 4,
                    client: 'Materiales Sostenibles',
                    clientId: 4,
                    material: 'Vidrio de Color',
                    materialType: 'vidrio',
                    quantity: 90,
                    unitPrice: 550,
                    total: 49500,
                    delivered: 88,
                    status: 'completed'
                },
                {
                    id: 9,
                    date: '2024-01-19',
                    collector: 'Juan Pérez',
                    collectorId: 1,
                    client: 'Empresa Verde S.A.',
                    clientId: 1,
                    material: 'Chatarra de Hierro',
                    materialType: 'metal',
                    quantity: 400,
                    unitPrice: 900,
                    total: 360000,
                    delivered: 395,
                    status: 'completed'
                },
                {
                    id: 10,
                    date: '2024-01-19',
                    collector: 'María González',
                    collectorId: 2,
                    client: 'Reciclajes del Norte',
                    clientId: 2,
                    material: 'Papel Blanco',
                    materialType: 'papel',
                    quantity: 160,
                    unitPrice: 850,
                    total: 136000,
                    delivered: 158,
                    status: 'completed'
                }
            ];

            filteredData = [...reportsData];
        }

        // Setup event listeners
        function setupEventListeners() {
            // Filter change events
            $('#startDate, #endDate, #collectorFilter, #clientFilter, #materialFilter').on('change', function() {
                // Auto-apply filters when changed
                applyFilters();
            });
        }

        // Apply filters
        function applyFilters() {
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();
            const collectorId = $('#collectorFilter').val();
            const clientId = $('#clientFilter').val();
            const materialType = $('#materialFilter').val();

            filteredData = reportsData.filter(item => {
                const matchesDate = (!startDate || item.date >= startDate) &&
                                  (!endDate || item.date <= endDate);
                const matchesCollector = !collectorId || item.collectorId.toString() === collectorId;
                const matchesClient = !clientId || item.clientId.toString() === clientId;
                const matchesMaterial = !materialType || item.materialType === materialType;

                return matchesDate && matchesCollector && matchesClient && matchesMaterial;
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
            $('#collectorFilter, #clientFilter, #materialFilter').val('');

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
                            <i class="fas fa-user-hard-hat me-2 text-primary"></i>
                            ${item.collector}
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

        // Update statistics
        function updateStatistics() {
            const totalCollected = filteredData.reduce((sum, item) => sum + item.quantity, 0);
            const totalDelivered = filteredData.reduce((sum, item) => sum + item.delivered, 0);
            const totalValue = filteredData.reduce((sum, item) => sum + item.total, 0);
            const difference = totalCollected - totalDelivered;

            // Animate counters
            animateCounter('#totalCollected', totalCollected);
            animateCounter('#totalDelivered', totalDelivered);
            animateCounter('#totalDifference', Math.abs(difference));
            animateCounter('#totalValue', totalValue, true);

            // Update difference styling
            const diffElement = $('#totalDifference').closest('.stats-card').find('.stats-change');
            if (difference > 0) {
                diffElement.removeClass('positive').addClass('negative');
                diffElement.html('<i class="fas fa-arrow-up"></i> ' + ((difference / totalCollected) * 100).toFixed(1) + '% de pérdida');
            } else if (difference < 0) {
                diffElement.removeClass('negative').addClass('positive');
                diffElement.html('<i class="fas fa-arrow-down"></i> ' + ((Math.abs(difference) / totalCollected) * 100).toFixed(1) + '% de ganancia');
            } else {
                diffElement.removeClass('negative positive');
                diffElement.html('<i class="fas fa-equals"></i> Sin diferencia');
            }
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
                    <span class="detail-label">Recolector:</span>
                    <span class="detail-value">${item.collector}</span>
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
                    <span class="detail-label">Cantidad Recolectada:</span>
                    <span class="detail-value">${item.quantity} kg</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Cantidad Entregada:</span>
                    <span class="detail-value">${item.delivered} kg</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Diferencia:</span>
                    <span class="detail-value ${item.quantity - item.delivered > 0 ? 'text-danger' : 'text-success'}">
                        ${item.quantity - item.delivered} kg
                    </span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Precio Unitario:</span>
                    <span class="detail-value">$${item.unitPrice.toLocaleString('es-CO')}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Total:</span>
                    <span class="detail-value text-primary fw-bold">$${item.total.toLocaleString('es-CO')}</span>
                </div>
            `;

            $('#detailContent').html(detailContent);
            $('#detailModal').modal('show');
        }

        // Export to PDF
        function exportToPDF() {
            showLoadingEffect();

            setTimeout(() => {
                Swal.fire({
                    title: '¡Exportación Exitosa!',
                    text: 'El reporte PDF ha sido generado correctamente',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 2000);
        }

        // Export to Excel
        function exportToExcel() {
            showLoadingEffect();

            setTimeout(() => {
                Swal.fire({
                    title: '¡Exportación Exitosa!',
                    text: 'El reporte Excel ha sido generado correctamente',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 2000);
        }

        // Show loading effect
        function showLoadingEffect() {
            const originalContent = $('#reportsTableBody').html();
            $('#reportsTableBody').html(`
                <tr>
                    <td colspan="8" class="text-center py-4">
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
