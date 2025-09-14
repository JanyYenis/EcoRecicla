@extends('layouts.index')

@section('css')
    <style>
        /* Material Count Badge */
        .material-count-badge {
            background: rgba(32, 201, 151, 0.1);
            color: #0d6e5d;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(32, 201, 151, 0.2);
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
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-list-alt"></i>
                    Gestión de Listas de Precios
                </h1>
                <p class="welcome-subtitle mb-0">
                    Administra y gestiona las listas de precios de materiales reciclables
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" type="button" class="action-btn me-2" data-bs-toggle="modal" data-bs-target="#addListModal">
                    <i class="fas fa-plus"></i>
                    Agregar Lista de Precios
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card stats-total">
                <h3 class="stats-number" id="totalLists">0</h3>
                <p class="stats-label">Total Listas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-active">
                <h3 class="stats-number" id="activeLists">0</h3>
                <p class="stats-label">Listas Activas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-inactive">
                <h3 class="stats-number" id="inactiveLists">0</h3>
                <p class="stats-label">Listas Inactivas</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-materials">
                <h3 class="stats-number" id="totalMaterials">0</h3>
                <p class="stats-label">Materiales Incluidos</p>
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
                    <input type="text" class="form-control search-input border-start-0" placeholder="Buscar listas por nombre..." id="searchInput">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="active">Listas activas</option>
                    <option value="inactive">Listas inactivas</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" id="dateFilter" placeholder="Filtrar por fecha">
            </div>
            <div class="col-md-2">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    <span id="listCount">0</span> encontradas
                </div>
            </div>
        </div>
    </div>

    <!-- Price Lists Table -->
    <div class="main-card">
        <div class="card-header-custom">
            <h5 class="card-title">
                <i class="fas fa-table me-2"></i>
                Lista de Precios de Materiales
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped" id="priceListsTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="30%">Nombre de la Lista</th>
                            <th width="15%">Fecha de Vigencia</th>
                            <th width="15%">Materiales Incluidos</th>
                            <th width="12%">Estado</th>
                            <th width="23%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="priceListsTableBody">
                        <!-- Table content will be loaded here -->
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <div class="empty-state d-none" id="emptyState">
                <i class="fas fa-list-alt"></i>
                <h5>No hay listas de precios registradas</h5>
                <p class="mb-0">Comienza creando tu primera lista de precios de materiales</p>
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
    @component('precios.modals.crear')
    @endcomponent
    @component('precios.modals.editar')
    @endcomponent
    @component('precios.modals.ver')
    @endcomponent
    @component('precios.modals.eliminar')
    @endcomponent
@endsection

@section('js')
    <script>
        // Global variables
        let priceLists = [];
        let filteredPriceLists = [];
        let currentPage = 1;
        const itemsPerPage = 10;
        let nextId = 1;

        // Sample data
        let materials = [];

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            renderPriceListsTable();
            updateStats();

            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            $('#addListDate, #editListDate').val(today);

            // Add initial material row
            addMaterialRow('add');
        });

        // Load sample data
        function loadSampleData() {
            // Sample materials
            materials = [
                { id: 1, name: 'Botellas PET', category: 'Plástico', unit: 'kg' },
                { id: 2, name: 'Vidrio Transparente', category: 'Vidrio', unit: 'kg' },
                { id: 3, name: 'Papel Periódico', category: 'Papel', unit: 'kg' },
                { id: 4, name: 'Latas de Aluminio', category: 'Metal', unit: 'unidad' },
                { id: 5, name: 'Residuos Orgánicos', category: 'Orgánico', unit: 'kg' },
                { id: 6, name: 'Cartón Corrugado', category: 'Papel', unit: 'kg' },
                { id: 7, name: 'Plástico HDPE', category: 'Plástico', unit: 'kg' },
                { id: 8, name: 'Vidrio de Color', category: 'Vidrio', unit: 'kg' },
                { id: 9, name: 'Chatarra de Hierro', category: 'Metal', unit: 'kg' },
                { id: 10, name: 'Papel Blanco', category: 'Papel', unit: 'kg' }
            ];

            // Sample price lists
            priceLists = [
                {
                    id: 1,
                    name: 'Lista de Precios Enero 2024',
                    date: '2024-01-01',
                    status: 'active',
                    materials: [
                        { materialId: 1, price: 1200 },
                        { materialId: 2, price: 800 },
                        { materialId: 3, price: 600 },
                        { materialId: 4, price: 50 }
                    ],
                    createdAt: '2024-01-01'
                },
                {
                    id: 2,
                    name: 'Lista de Precios Febrero 2024',
                    date: '2024-02-01',
                    status: 'active',
                    materials: [
                        { materialId: 1, price: 1300 },
                        { materialId: 2, price: 850 },
                        { materialId: 5, price: 400 },
                        { materialId: 6, price: 700 }
                    ],
                    createdAt: '2024-02-01'
                },
                {
                    id: 3,
                    name: 'Lista de Precios Marzo 2024',
                    date: '2024-03-01',
                    status: 'active',
                    materials: [
                        { materialId: 7, price: 1100 },
                        { materialId: 8, price: 750 },
                        { materialId: 9, price: 900 },
                        { materialId: 10, price: 800 }
                    ],
                    createdAt: '2024-03-01'
                },
                {
                    id: 4,
                    name: 'Lista de Precios Diciembre 2023',
                    date: '2023-12-01',
                    status: 'inactive',
                    materials: [
                        { materialId: 1, price: 1100 },
                        { materialId: 2, price: 750 },
                        { materialId: 3, price: 550 }
                    ],
                    createdAt: '2023-12-01'
                },
                {
                    id: 5,
                    name: 'Lista de Precios Especial Navidad',
                    date: '2023-12-20',
                    status: 'inactive',
                    materials: [
                        { materialId: 4, price: 60 },
                        { materialId: 5, price: 450 },
                        { materialId: 6, price: 750 },
                        { materialId: 7, price: 1150 },
                        { materialId: 8, price: 800 }
                    ],
                    createdAt: '2023-12-20'
                }
            ];

            nextId = Math.max(...priceLists.map(p => p.id)) + 1;
            filteredPriceLists = [...priceLists];
        }

        // Setup event listeners
        function setupEventListeners() {
            $('#searchInput').on('input', function() {
                filterPriceLists();
            });

            $('#statusFilter, #dateFilter').on('change', function() {
                filterPriceLists();
            });

            // Form validation
            $('#addListForm').on('submit', function(e) {
                e.preventDefault();
                savePriceList();
            });

            $('#editListForm').on('submit', function(e) {
                e.preventDefault();
                updatePriceList();
            });
        }

        // Filter price lists
        function filterPriceLists() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const dateFilter = $('#dateFilter').val();

            filteredPriceLists = priceLists.filter(list => {
                const matchesSearch = list.name.toLowerCase().includes(searchTerm);
                const matchesStatus = !statusFilter || list.status === statusFilter;
                const matchesDate = !dateFilter || list.date === dateFilter;

                return matchesSearch && matchesStatus && matchesDate;
            });

            currentPage = 1;
            renderPriceListsTable();
        }

        // Render price lists table
        function renderPriceListsTable() {
            const tbody = $('#priceListsTableBody');
            const emptyState = $('#emptyState');

            if (filteredPriceLists.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                $('#listCount').text('0');
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredPriceLists.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredPriceLists.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((list, index) => {
                const statusClass = list.status === 'active' ? 'status-active' : 'status-inactive';
                const statusText = list.status === 'active' ? 'Activa' : 'Inactiva';
                const statusIcon = list.status === 'active' ? 'fa-check-circle' : 'fa-times-circle';

                const materialCount = list.materials.length;

                const row = `
                    <tr>
                        <td>${startIndex + index + 1}</td>
                        <td>
                            <div class="list-name">${list.name}</div>
                            <div class="list-date">Creada el ${formatDate(list.createdAt)}</div>
                        </td>
                        <td>
                            <span class="date-display">
                                <i class="fas fa-calendar me-1"></i>
                                ${formatDate(list.date)}
                            </span>
                        </td>
                        <td>
                            <span class="material-count-badge">
                                <i class="fas fa-list me-1"></i>
                                ${materialCount} material${materialCount !== 1 ? 'es' : ''}
                            </span>
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex">
                                <button type="button" class="btn-action btn-view" onclick="viewPriceList(${list.id})" title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn-action btn-edit" onclick="editPriceList(${list.id})" title="Editar lista">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="deletePriceList(${list.id})" title="Eliminar lista">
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
            $('#listCount').text(totalItems);
        }

        // Add material row
        function addMaterialRow(modalType) {
            const tableBodyId = modalType === 'add' ? 'addMaterialsTableBody' : 'editMaterialsTableBody';
            const tbody = $(`#${tableBodyId}`);
            const rowIndex = tbody.children().length;

            const materialOptions = materials.map(material =>
                `<option value="${material.id}">${material.name} (${material.category} - ${material.unit})</option>`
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
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control price-input" name="price" min="0" step="0.01" placeholder="0.00" required>
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn-remove-row" onclick="removeMaterialRow(this)" title="Eliminar fila">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;

            tbody.append(row);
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
                    text: 'Debe mantener al menos un material en la lista',
                    icon: 'warning',
                    confirmButtonColor: '#ffc107'
                });
            }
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
            const totalPages = Math.ceil(filteredPriceLists.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderPriceListsTable();
        }

        // Update stats
        function updateStats() {
            const totalLists = priceLists.length;
            const activeLists = priceLists.filter(p => p.status === 'active').length;
            const inactiveLists = priceLists.filter(p => p.status === 'inactive').length;
            const totalMaterials = priceLists.reduce((sum, list) => sum + list.materials.length, 0);

            // Animate counters
            animateCounter('#totalLists', totalLists);
            animateCounter('#activeLists', activeLists);
            animateCounter('#inactiveLists', inactiveLists);
            animateCounter('#totalMaterials', totalMaterials);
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

        // Save price list
        function savePriceList() {
            const name = $('#addListName').val().trim();
            const date = $('#addListDate').val();

            // Get materials and prices
            const materials = [];
            $('#addMaterialsTableBody tr').each(function() {
                const materialId = parseInt($(this).find('.material-select').val());
                const price = parseFloat($(this).find('.price-input').val());

                if (materialId && price >= 0) {
                    materials.push({ materialId, price });
                }
            });

            // Validation
            if (!name || !date) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (materials.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe agregar al menos un material con precio',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check for duplicate materials
            const materialIds = materials.map(m => m.materialId);
            const uniqueMaterialIds = [...new Set(materialIds)];
            if (materialIds.length !== uniqueMaterialIds.length) {
                Swal.fire({
                    title: 'Error',
                    text: 'No puede agregar el mismo material más de una vez',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if list name already exists
            if (priceLists.some(p => p.name.toLowerCase() === name.toLowerCase())) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe una lista con este nombre',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Create new price list
            const newPriceList = {
                id: nextId++,
                name: name,
                date: date,
                status: 'active',
                materials: materials,
                createdAt: new Date().toISOString().split('T')[0]
            };

            priceLists.push(newPriceList);
            filteredPriceLists = [...priceLists];

            // Close modal and reset form
            $('#addListModal').modal('hide');
            $('#addListForm')[0].reset();
            $('#addMaterialsTableBody').empty();
            addMaterialRow('add');

            // Update table and stats
            renderPriceListsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Lista Creada!',
                text: 'La lista de precios ha sido creada exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Edit price list
        function editPriceList(listId) {
            const list = priceLists.find(p => p.id === listId);
            if (!list) return;

            // Populate form
            $('#editListId').val(list.id);
            $('#editListName').val(list.name);
            $('#editListDate').val(list.date);

            // Clear and populate materials table
            $('#editMaterialsTableBody').empty();

            list.materials.forEach(material => {
                addMaterialRow('edit');
                const lastRow = $('#editMaterialsTableBody tr:last');
                lastRow.find('.material-select').val(material.materialId);
                lastRow.find('.price-input').val(material.price);
            });

            // Show modal
            $('#editListModal').modal('show');
        }

        // Update price list
        function updatePriceList() {
            const listId = parseInt($('#editListId').val());
            const name = $('#editListName').val().trim();
            const date = $('#editListDate').val();

            // Get materials and prices
            const materials = [];
            $('#editMaterialsTableBody tr').each(function() {
                const materialId = parseInt($(this).find('.material-select').val());
                const price = parseFloat($(this).find('.price-input').val());

                if (materialId && price >= 0) {
                    materials.push({ materialId, price });
                }
            });

            // Validation
            if (!name || !date) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (materials.length === 0) {
                Swal.fire({
                    title: 'Error',
                    text: 'Debe agregar al menos un material con precio',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check for duplicate materials
            const materialIds = materials.map(m => m.materialId);
            const uniqueMaterialIds = [...new Set(materialIds)];
            if (materialIds.length !== uniqueMaterialIds.length) {
                Swal.fire({
                    title: 'Error',
                    text: 'No puede agregar el mismo material más de una vez',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if list name already exists (excluding current list)
            if (priceLists.some(p => p.name.toLowerCase() === name.toLowerCase() && p.id !== listId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otra lista con este nombre',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update price list
            const listIndex = priceLists.findIndex(p => p.id === listId);
            if (listIndex !== -1) {
                priceLists[listIndex] = {
                    ...priceLists[listIndex],
                    name: name,
                    date: date,
                    materials: materials
                };

                filteredPriceLists = [...priceLists];

                // Close modal and reset form
                $('#editListModal').modal('hide');
                $('#editListForm')[0].reset();

                // Update table and stats
                renderPriceListsTable();
                updateStats();

                // Show success message
                Swal.fire({
                    title: '¡Lista Actualizada!',
                    text: 'Los datos de la lista han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#007bff',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // View price list
        function viewPriceList(listId) {
            const list = priceLists.find(p => p.id === listId);
            if (!list) return;

            // Populate view modal
            $('#viewListName').text(list.name);
            $('#viewListDate').text(formatDate(list.date));

            const statusClass = list.status === 'active' ? 'status-active' : 'status-inactive';
            const statusText = list.status === 'active' ? 'Activa' : 'Inactiva';
            const statusIcon = list.status === 'active' ? 'fa-check-circle' : 'fa-times-circle';
            $('#viewListStatus').html(`<span class="status-badge ${statusClass}"><i class="fas ${statusIcon}"></i> ${statusText}</span>`);

            $('#viewListMaterialCount').text(`${list.materials.length} material${list.materials.length !== 1 ? 'es' : ''}`);

            // Load materials table
            const materialsTable = $('#viewMaterialsTable');
            materialsTable.empty();

            list.materials.forEach((listMaterial, index) => {
                const material = materials.find(m => m.id === listMaterial.materialId);
                if (material) {
                    materialsTable.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td>${material.name}</td>
                            <td>${material.category}</td>
                            <td>${material.unit}</td>
                            <td class="price-display">$${listMaterial.price.toLocaleString('es-CO', {minimumFractionDigits: 2})}</td>
                        </tr>
                    `);
                }
            });

            // Show modal
            $('#viewListModal').modal('show');
        }

        // Delete price list
        function deletePriceList(listId) {
            const list = priceLists.find(p => p.id === listId);
            if (!list) return;

            // Populate delete modal
            $('#deleteListId').val(list.id);
            $('#deleteListName').text(list.name);
            $('#deleteListInfo').text(`${list.materials.length} material${list.materials.length !== 1 ? 'es' : ''} incluido${list.materials.length !== 1 ? 's' : ''} - Vigencia: ${formatDate(list.date)}`);

            // Show modal
            $('#deleteListModal').modal('show');
        }

        // Confirm delete price list
        function confirmDeletePriceList() {
            const listId = parseInt($('#deleteListId').val());

            // Remove price list from array
            priceLists = priceLists.filter(p => p.id !== listId);
            filteredPriceLists = [...priceLists];

            // Close modal
            $('#deleteListModal').modal('hide');

            // Update table and stats
            renderPriceListsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Lista Eliminada!',
                text: 'La lista de precios ha sido eliminada exitosamente',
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
