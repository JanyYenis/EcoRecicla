@extends('layouts.index')

@section('css')
    <style>
        /* Category Badges */
        .category-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid;
        }

        .category-plastico {
            background: rgba(255, 193, 7, 0.1);
            color: #856404;
            border-color: rgba(255, 193, 7, 0.2);
        }

        .category-vidrio {
            background: rgba(0, 123, 255, 0.1);
            color: var(--blue);
            border-color: rgba(0, 123, 255, 0.2);
        }

        .category-papel {
            background: rgba(40, 167, 69, 0.1);
            color: var(--dark-green);
            border-color: rgba(40, 167, 69, 0.2);
        }

        .category-metal {
            background: rgba(108, 117, 125, 0.1);
            color: var(--gray-600);
            border-color: rgba(108, 117, 125, 0.2);
        }

        .category-organico {
            background: rgba(253, 126, 20, 0.1);
            color: #8a4a00;
            border-color: rgba(253, 126, 20, 0.2);
        }

        /* Unit Badge */
        .unit-badge {
            background: rgba(32, 201, 151, 0.1);
            color: #0d6e5d;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(32, 201, 151, 0.2);
        }
    </style>
@endsection

@section('contenido')
    <!-- Welcome Section -->
    <div class="welcome-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="welcome-title">
                    <i class="fas fa-recycle"></i>
                    Gestión de Materiales
                </h1>
                <p class="welcome-subtitle mb-0">
                    Administra y gestiona los materiales reciclables del sistema
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="#" type="button" class="action-btn me-2" data-bs-toggle="modal" data-bs-target="#addMaterialModal">
                    <i class="fas fa-plus"></i>
                    Agregar Material
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stats-card stats-total">
                <h3 class="stats-number" id="totalMaterials">0</h3>
                <p class="stats-label">Total Materiales</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-active">
                <h3 class="stats-number" id="activeMaterials">0</h3>
                <p class="stats-label">Materiales Activos</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-inactive">
                <h3 class="stats-number" id="inactiveMaterials">0</h3>
                <p class="stats-label">Materiales Inactivos</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card stats-categories">
                <h3 class="stats-number" id="totalCategories">0</h3>
                <p class="stats-label">Categorías Diferentes</p>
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
                    <input type="text" class="form-control search-input border-start-0" placeholder="Buscar materiales por nombre o descripción..." id="searchInput">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="statusFilter">
                    <option value="">Todos los estados</option>
                    <option value="active">Materiales activos</option>
                    <option value="inactive">Materiales inactivos</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="categoryFilter">
                    <option value="">Todas las categorías</option>
                    <option value="plastico">Plástico</option>
                    <option value="vidrio">Vidrio</option>
                    <option value="papel">Papel</option>
                    <option value="metal">Metal</option>
                    <option value="organico">Orgánico</option>
                </select>
            </div>
            <div class="col-md-2">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    <span id="materialCount">0</span> encontrados
                </div>
            </div>
        </div>
    </div>

    <!-- Materials Table -->
    <div class="main-card">
        <div class="card-header-custom">
            <h5 class="card-title">
                <i class="fas fa-list me-2"></i>
                Lista de Materiales Reciclables
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped" id="materialsTable">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="25%">Nombre del Material</th>
                            <th width="15%">Categoría</th>
                            <th width="12%">Unidad de Medida</th>
                            <th width="25%">Descripción</th>
                            <th width="10%">Estado</th>
                            <th width="8%">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="materialsTableBody">
                        <!-- Table content will be loaded here -->
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <div class="empty-state d-none" id="emptyState">
                <i class="fas fa-recycle"></i>
                <h5>No hay materiales registrados</h5>
                <p class="mb-0">Comienza agregando tu primer material reciclable al sistema</p>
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
    @component('materiales.modals.crear')
    @endcomponent
    @component('materiales.modals.editar')
    @endcomponent
    @component('materiales.modals.eliminar')
    @endcomponent
@endsection

@section('js')
    <script>
        // Global variables
        let materials = [];
        let filteredMaterials = [];
        let currentPage = 1;
        const itemsPerPage = 10;
        let nextId = 1;

        // Initialize
        $(document).ready(function() {
            loadSampleData();
            setupEventListeners();
            renderMaterialsTable();
            updateStats();
        });

        // Load sample data
        function loadSampleData() {
            materials = [
                {
                    id: 1,
                    name: 'Botellas PET',
                    category: 'plastico',
                    unit: 'kg',
                    description: 'Botellas de plástico transparente tipo PET, ideales para reciclaje',
                    status: 'active',
                    createdAt: '2024-01-15'
                },
                {
                    id: 2,
                    name: 'Vidrio Transparente',
                    category: 'vidrio',
                    unit: 'kg',
                    description: 'Botellas y envases de vidrio transparente sin etiquetas',
                    status: 'active',
                    createdAt: '2024-01-10'
                },
                {
                    id: 3,
                    name: 'Papel Periódico',
                    category: 'papel',
                    unit: 'kg',
                    description: 'Papel de periódico limpio y seco, sin grapas ni clips',
                    status: 'active',
                    createdAt: '2024-01-08'
                },
                {
                    id: 4,
                    name: 'Latas de Aluminio',
                    category: 'metal',
                    unit: 'unidad',
                    description: 'Latas de bebidas de aluminio, limpias y sin contenido',
                    status: 'active',
                    createdAt: '2024-01-05'
                },
                {
                    id: 5,
                    name: 'Residuos Orgánicos',
                    category: 'organico',
                    unit: 'kg',
                    description: 'Restos de frutas, verduras y material orgánico compostable',
                    status: 'active',
                    createdAt: '2024-01-03'
                },
                {
                    id: 6,
                    name: 'Cartón Corrugado',
                    category: 'papel',
                    unit: 'kg',
                    description: 'Cajas de cartón corrugado, limpias y aplastadas',
                    status: 'active',
                    createdAt: '2024-01-01'
                },
                {
                    id: 7,
                    name: 'Plástico HDPE',
                    category: 'plastico',
                    unit: 'kg',
                    description: 'Envases de plástico HDPE como botellas de detergente',
                    status: 'inactive',
                    createdAt: '2023-12-28'
                },
                {
                    id: 8,
                    name: 'Vidrio de Color',
                    category: 'vidrio',
                    unit: 'kg',
                    description: 'Botellas de vidrio verde, ámbar o azul',
                    status: 'active',
                    createdAt: '2023-12-25'
                },
                {
                    id: 9,
                    name: 'Chatarra de Hierro',
                    category: 'metal',
                    unit: 'kg',
                    description: 'Piezas de hierro y acero para reciclaje industrial',
                    status: 'active',
                    createdAt: '2023-12-20'
                },
                {
                    id: 10,
                    name: 'Papel Blanco',
                    category: 'papel',
                    unit: 'kg',
                    description: 'Papel de oficina blanco, sin tintas ni grapas',
                    status: 'active',
                    createdAt: '2023-12-15'
                }
            ];

            nextId = Math.max(...materials.map(m => m.id)) + 1;
            filteredMaterials = [...materials];
        }

        // Setup event listeners
        function setupEventListeners() {
            $('#searchInput').on('input', function() {
                filterMaterials();
            });

            $('#statusFilter, #categoryFilter').on('change', function() {
                filterMaterials();
            });

            // Form validation
            $('#addMaterialForm').on('submit', function(e) {
                e.preventDefault();
                saveMaterial();
            });

            $('#editMaterialForm').on('submit', function(e) {
                e.preventDefault();
                updateMaterial();
            });
        }

        // Filter materials
        function filterMaterials() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const categoryFilter = $('#categoryFilter').val();

            filteredMaterials = materials.filter(material => {
                const matchesSearch = material.name.toLowerCase().includes(searchTerm) ||
                                    material.description.toLowerCase().includes(searchTerm);

                const matchesStatus = !statusFilter || material.status === statusFilter;
                const matchesCategory = !categoryFilter || material.category === categoryFilter;

                return matchesSearch && matchesStatus && matchesCategory;
            });

            currentPage = 1;
            renderMaterialsTable();
        }

        // Render materials table
        function renderMaterialsTable() {
            const tbody = $('#materialsTableBody');
            const emptyState = $('#emptyState');

            if (filteredMaterials.length === 0) {
                tbody.empty();
                emptyState.removeClass('d-none');
                updatePaginationInfo(0, 0, 0);
                $('#pagination').empty();
                $('#materialCount').text('0');
                return;
            }

            emptyState.addClass('d-none');

            // Calculate pagination
            const totalItems = filteredMaterials.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const pageItems = filteredMaterials.slice(startIndex, endIndex);

            // Render table rows
            tbody.empty();
            pageItems.forEach((material, index) => {
                const statusClass = material.status === 'active' ? 'status-active' : 'status-inactive';
                const statusText = material.status === 'active' ? 'Activo' : 'Inactivo';
                const statusIcon = material.status === 'active' ? 'fa-check-circle' : 'fa-times-circle';

                const categoryClass = `category-${material.category}`;
                const categoryText = getCategoryText(material.category);

                const unitText = getUnitText(material.unit);

                const row = `
                    <tr>
                        <td>${startIndex + index + 1}</td>
                        <td>
                            <div class="material-name">${material.name}</div>
                            <div class="material-description" title="${material.description}">${material.description}</div>
                        </td>
                        <td>
                            <span class="category-badge ${categoryClass}">
                                <i class="fas ${getCategoryIcon(material.category)}"></i>
                                ${categoryText}
                            </span>
                        </td>
                        <td>
                            <span class="unit-badge">
                                ${unitText}
                            </span>
                        </td>
                        <td>
                            <span title="${material.description}">${material.description.length > 50 ? material.description.substring(0, 50) + '...' : material.description}</span>
                        </td>
                        <td>
                            <span class="status-badge ${statusClass}">
                                <i class="fas ${statusIcon}"></i>
                                ${statusText}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex">
                                <button type="button" class="btn-action btn-edit" onclick="editMaterial(${material.id})" title="Editar material">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn-action btn-delete" onclick="deleteMaterial(${material.id})" title="Eliminar material">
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
            $('#materialCount').text(totalItems);
        }

        // Get category text
        function getCategoryText(category) {
            const categories = {
                'plastico': 'Plástico',
                'vidrio': 'Vidrio',
                'papel': 'Papel',
                'metal': 'Metal',
                'organico': 'Orgánico'
            };
            return categories[category] || 'Desconocido';
        }

        // Get category icon
        function getCategoryIcon(category) {
            const icons = {
                'plastico': 'fa-bottle-water',
                'vidrio': 'fa-wine-bottle',
                'papel': 'fa-newspaper',
                'metal': 'fa-industry',
                'organico': 'fa-leaf'
            };
            return icons[category] || 'fa-recycle';
        }

        // Get unit text
        function getUnitText(unit) {
            const units = {
                'kg': 'Kilogramos',
                'tonelada': 'Toneladas',
                'unidad': 'Unidades',
                'litro': 'Litros',
                'metro': 'Metros'
            };
            return units[unit] || 'Desconocido';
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
            const totalPages = Math.ceil(filteredMaterials.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            renderMaterialsTable();
        }

        // Update stats
        function updateStats() {
            const totalMaterials = materials.length;
            const activeMaterials = materials.filter(m => m.status === 'active').length;
            const inactiveMaterials = materials.filter(m => m.status === 'inactive').length;
            const totalCategories = [...new Set(materials.map(m => m.category))].length;

            // Animate counters
            animateCounter('#totalMaterials', totalMaterials);
            animateCounter('#activeMaterials', activeMaterials);
            animateCounter('#inactiveMaterials', inactiveMaterials);
            animateCounter('#totalCategories', totalCategories);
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

        // Save material
        function saveMaterial() {
            const name = $('#addMaterialName').val().trim();
            const category = $('#addMaterialCategory').val();
            const unit = $('#addMaterialUnit').val();
            const description = $('#addMaterialDescription').val().trim();
            const status = $('#addMaterialStatus').val();

            // Validation
            if (!name || !category || !unit || !status) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if material name already exists
            if (materials.some(m => m.name.toLowerCase() === name.toLowerCase())) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe un material con este nombre',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Create new material
            const newMaterial = {
                id: nextId++,
                name: name,
                category: category,
                unit: unit,
                description: description || 'Sin descripción',
                status: status,
                createdAt: new Date().toISOString().split('T')[0]
            };

            materials.push(newMaterial);
            filteredMaterials = [...materials];

            // Close modal and reset form
            $('#addMaterialModal').modal('hide');
            $('#addMaterialForm')[0].reset();

            // Update table and stats
            renderMaterialsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Material Agregado!',
                text: 'El material ha sido registrado exitosamente',
                icon: 'success',
                confirmButtonColor: '#28a745',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Edit material
        function editMaterial(materialId) {
            const material = materials.find(m => m.id === materialId);
            if (!material) return;

            // Populate form
            $('#editMaterialId').val(material.id);
            $('#editMaterialName').val(material.name);
            $('#editMaterialCategory').val(material.category);
            $('#editMaterialUnit').val(material.unit);
            $('#editMaterialDescription').val(material.description);
            $('#editMaterialStatus').val(material.status);

            // Show modal
            $('#editMaterialModal').modal('show');
        }

        // Update material
        function updateMaterial() {
            const materialId = parseInt($('#editMaterialId').val());
            const name = $('#editMaterialName').val().trim();
            const category = $('#editMaterialCategory').val();
            const unit = $('#editMaterialUnit').val();
            const description = $('#editMaterialDescription').val().trim();
            const status = $('#editMaterialStatus').val();

            // Validation
            if (!name || !category || !unit || !status) {
                Swal.fire({
                    title: 'Error',
                    text: 'Todos los campos obligatorios deben ser completados',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Check if material name already exists (excluding current material)
            if (materials.some(m => m.name.toLowerCase() === name.toLowerCase() && m.id !== materialId)) {
                Swal.fire({
                    title: 'Error',
                    text: 'Ya existe otro material con este nombre',
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            // Update material
            const materialIndex = materials.findIndex(m => m.id === materialId);
            if (materialIndex !== -1) {
                materials[materialIndex] = {
                    ...materials[materialIndex],
                    name: name,
                    category: category,
                    unit: unit,
                    description: description || 'Sin descripción',
                    status: status
                };

                filteredMaterials = [...materials];

                // Close modal and reset form
                $('#editMaterialModal').modal('hide');
                $('#editMaterialForm')[0].reset();

                // Update table and stats
                renderMaterialsTable();
                updateStats();

                // Show success message
                Swal.fire({
                    title: '¡Material Actualizado!',
                    text: 'Los datos del material han sido actualizados exitosamente',
                    icon: 'success',
                    confirmButtonColor: '#007bff',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        }

        // Delete material
        function deleteMaterial(materialId) {
            const material = materials.find(m => m.id === materialId);
            if (!material) return;

            // Populate delete modal
            $('#deleteMaterialId').val(material.id);
            $('#deleteMaterialName').text(material.name);
            $('#deleteMaterialCategory').text(`${getCategoryText(material.category)} - ${getUnitText(material.unit)}`);

            // Show modal
            $('#deleteMaterialModal').modal('show');
        }

        // Confirm delete material
        function confirmDeleteMaterial() {
            const materialId = parseInt($('#deleteMaterialId').val());

            // Remove material from array
            materials = materials.filter(m => m.id !== materialId);
            filteredMaterials = [...materials];

            // Close modal
            $('#deleteMaterialModal').modal('hide');

            // Update table and stats
            renderMaterialsTable();
            updateStats();

            // Show success message
            Swal.fire({
                title: '¡Material Eliminado!',
                text: 'El material ha sido eliminado exitosamente',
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
