<!DOCTYPE html>
<html lang="es">

<head>
    <!-- 
    Sistema de Gestión de Usuarios - FontTrack
    @author Jesus Feliepe Aviles
    @version 2.0.0
    Descripción: Interfaz para la administración de usuarios del sistema,
    incluyendo registro, edición, visualización y búsqueda avanzada
    -->
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Enlaces a librerías externas -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    
    <style>
/* Variables CSS optimizadas */
:root {
    --primary-blue: #4a90e2;
    --secondary-blue: #5dade2;
    --light-blue: #87ceeb;
    --dark-blue: #2c5f7d;
    --bg-gradient: linear-gradient(to bottom, #e8f4f8 0%, #ffffff 50%, #e8f4f8 100%);
    --card-bg: rgba(255, 255, 255, 0.85);
    --border-color: rgba(135, 206, 250, 0.3);
    --shadow-light: 0 8px 32px rgba(74, 144, 226, 0.15);
}

/* Reset mínimo */
*, *::before, *::after { 
    box-sizing: border-box; 
    margin: 0; 
    padding: 0; 
}

/* Estilos base optimizados */
body {
    font-family: "Lato", "Segoe UI", system-ui, -apple-system, sans-serif;
    color: var(--dark-blue);
    min-height: 100vh;
    background: var(--bg-gradient);
    line-height: 1.4;
    padding: 20px 0;
}

/* Fondo decorativo simplificado */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: 
        radial-gradient(circle at 20% 30%, rgba(173, 216, 230, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(135, 206, 250, 0.1) 0%, transparent 50%);
    pointer-events: none;
    z-index: -1;
}

/* Navbar optimizada */
.navbar {
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    border-bottom: 2px solid var(--border-color);
    box-shadow: var(--shadow-light);
    padding: 15px;
    position: sticky;
    top: 0;
    z-index: 100;
    margin: 0 auto 30px;
    max-width: 1400px;
    border-radius: 0 0 15px 15px;
}

.navbar .logo {
    cursor: pointer;
    transition: transform 0.2s ease;
    height: 70px;
    width: 100px;
    object-fit: contain;
}

.navbar .logo:hover {
    transform: scale(1.05);
}

.navbar-brand {
    color: var(--primary-blue);
    font-weight: 700;
    font-size: 1.5rem;
}

.nav-link {
    color: var(--dark-blue) !important;
    font-weight: 600;
    padding: 12px 20px !important;
    border-radius: 12px;
    transition: all 0.2s ease;
    background: rgba(135, 206, 250, 0.1);
}

.nav-link:hover,
.nav-link.active {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white !important;
    transform: translateY(-1px);
}

/* Perfil de usuario */
.user-profile {
    display: flex;
    align-items: center;
    cursor: pointer;
    padding: 8px 15px;
    border-radius: 15px;
    background: var(--card-bg);
    border: 2px solid var(--border-color);
    transition: all 0.2s ease;
}

.user-profile:hover {
    background: white;
    transform: translateY(-2px);
    box-shadow: var(--shadow-light);
}

.user-profile img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    margin-right: 12px;
    border: 2px solid var(--primary-blue);
    object-fit: cover;
}

.user-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    box-shadow: var(--shadow-light);
    padding: 10px 0;
    min-width: 180px;
    display: none;
    border: 2px solid var(--border-color);
}

.user-dropdown.show {
    display: block;
}

.user-dropdown a {
    display: block;
    padding: 10px 20px;
    color: var(--dark-blue);
    text-decoration: none;
    transition: all 0.2s ease;
}

.user-dropdown a:hover {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
}

/* Contenedor principal */
.container {
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    border: 2px solid var(--border-color);
    border-radius: 20px;
    box-shadow: var(--shadow-light);
    padding: 2rem;
    margin: 0 auto 30px;
    max-width: 1400px;
    width: 95%;
}

/* Títulos */
h2 {
    text-align: center;
    font-size: 2rem;
    color: var(--primary-blue);
    font-weight: 700;
    margin-bottom: 2rem;
    position: relative;
}

h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
}

/* Buscador */
.search-container {
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 20px;
    border: 2px solid var(--border-color);
}

.search-input {
    border: 2px solid rgba(135, 206, 250, 0.4);
    border-radius: 12px;
    padding: 15px 20px;
    font-size: 1rem;
    background: rgba(255, 255, 255, 0.9);
    color: var(--dark-blue);
    transition: all 0.2s ease;
    width: 100%;
}

.search-input:focus {
    border-color: var(--primary-blue);
    outline: none;
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
}

/* Botones optimizados */
.btn {
    font-weight: 700;
    border: 0;
    padding: 12px 24px;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #3a7bc8, #4d9dd2);
    transform: translateY(-2px);
}

.btn-info {
    background: linear-gradient(135deg, var(--secondary-blue), var(--light-blue));
    color: white;
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107, #ffb347);
    color: var(--dark-blue);
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545, #e25562);
    color: white;
}

.btn-sm {
    padding: 8px 16px;
    font-size: 0.9rem;
}

.btn-outline-light {
    background: rgba(255, 255, 255, 0.9);
    border: 2px solid rgba(135, 206, 250, 0.4);
    color: var(--dark-blue);
}

.btn-outline-light:hover {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    border-color: var(--primary-blue);
}

/* Tabla optimizada */
.table-responsive {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    background: var(--card-bg);
    border: 2px solid var(--border-color);
    margin-bottom: 20px;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table thead {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
}

.table th {
    padding: 15px;
    font-weight: 600;
    text-align: left;
}

.table td {
    padding: 12px 15px;
    border-bottom: 1px solid rgba(135, 206, 250, 0.2);
    color: var(--dark-blue);
}

.table tbody tr {
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background: rgba(74, 144, 226, 0.05);
}

/* Paginación */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    padding: 20px 0;
    list-style: none;
}

.pagination li a,
.pagination li span {
    padding: 10px 15px;
    background: var(--card-bg);
    border: 2px solid var(--border-color);
    color: var(--dark-blue);
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    display: inline-block;
    min-width: 40px;
    text-align: center;
}

.pagination li a:hover {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    border-color: var(--primary-blue);
}

.pagination .active span {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    border-color: var(--primary-blue);
}

/* Modales */
.modal-content {
    border-radius: 20px;
    border: 2px solid var(--border-color);
    background: var(--card-bg);
    backdrop-filter: blur(10px);
}

.modal-header {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    border-radius: 20px 20px 0 0;
    padding: 20px;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 20px;
    border-top: 2px solid var(--border-color);
}

/* Controles de formulario */
.form-control,
.form-select {
    border: 2px solid rgba(135, 206, 250, 0.4);
    border-radius: 12px;
    padding: 12px 15px;
    background: rgba(255, 255, 255, 0.9);
    color: var(--dark-blue);
    transition: all 0.2s ease;
    width: 100%;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-blue);
    outline: none;
    box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
}

.form-label {
    font-weight: 600;
    color: var(--dark-blue);
    margin-bottom: 5px;
    display: block;
}

/* Vista previa de imagen */
.image-preview {
    max-width: 150px;
    max-height: 150px;
    border-radius: 15px;
    border: 3px solid rgba(74, 144, 226, 0.3);
    object-fit: cover;
}

/* Responsive optimizado */
@media (max-width: 768px) {
    .container {
        padding: 1.5rem;
        width: 98%;
    }
    
    h2 {
        font-size: 1.5rem;
    }
    
    .navbar {
        padding: 10px;
    }
    
    .nav-link {
        padding: 10px 15px !important;
        margin: 2px 0;
    }
    
    .search-container {
        padding: 15px;
    }
    
    .table th,
    .table td {
        padding: 10px;
        font-size: 0.9rem;
    }
    
    .btn {
        padding: 10px 20px;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .container {
        padding: 1rem;
    }
    
    h2 {
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
    }
    
    .user-profile img {
        width: 35px;
        height: 35px;
    }
    
    .pagination li a,
    .pagination li span {
        padding: 8px 12px;
        min-width: 35px;
    }
}
</style>
</head>

<body>
    <!-- Barra de navegación principal -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Logo de la aplicación -->
            <img src="{{ asset('img/FontTrack.png') }}" alt="logo" height="70px" width="100px" class="logo"
                onclick="window.location.href='{{ route('users') }}'">
            
            <!-- Botón de menú móvil -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Enlaces de navegación -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('materials') }}">
                            <i class="bi bi-box-seam me-2"></i>Materiales
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('lugares.index') }}">
                            <i class="bi bi-geo-alt me-2"></i>Lugares
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('reportes.index') }}">
                            <i class="bi bi-file-text me-2"></i>Reportes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('vehiculos.index') }}">
                            <i class="bi bi-truck me-2"></i>Vehículos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.backups.index') }}">
                            <i class="bi bi-database me-2"></i>Backups
                        </a>
                    </li>
                </ul>

                <!-- Perfil de usuario -->
                <div class="user-profile ms-auto">
                    <img src="{{ Auth::user()->foto_usuario_url ?? asset('img/usuario_default.png') }}"
                        alt="Foto de perfil">
                    <span class="user-name">{{ Auth::user()->nombre }}</span>
                    <div class="user-dropdown">
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <div class="container mt-3">
        <h2 class="mb-4">Lista de Usuarios</h2>

        <!-- Buscador de usuarios -->
        <div class="search-container">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="input-group">
                        <input type="text" id="searchUsers" class="form-control search-input"
                            placeholder="Buscar usuarios por nombre, correo o tipo...">
                        <button class="btn btn-outline-light" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón para registrar nuevo usuario -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalRegistro"
            id="btnNuevoUsuario">
            <i class="bi bi-person-plus"></i> Registrar Usuario
        </button>

        <!-- Tabla de usuarios -->
        <div class="table-responsive mt-3">
            <table class="table" id="tablaUsuarios">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Tipo</th>
                        <th>Foto</th>
                        <th>Lugar</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    @foreach($usuarios as $usuario)
                        <tr data-id="{{ $usuario->id_usuario }}">
                            <td>{{ $usuario->nombre }}</td>
                            <td>{{ $usuario->correo }}</td>
                            <td>{{ $usuario->tipo_usuario == 1 ? 'Admin' : 'Usuario' }}</td>
                            <td>
                                <img src="{{ $usuario->foto_usuario_url ?? asset('img/usuario_default.png') }}" alt="Foto"
                                    width="50" class="rounded">
                            </td>
                            <td>{{ optional($usuario->lugar)->nombre ?? 'Sin asignar' }}</td>
                            <td>
                                <button class="btn btn-info btn-sm btnVer" data-id="{{ $usuario->id_usuario }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $usuario->id_usuario }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btnEliminar" data-id="{{ $usuario->id_usuario }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <nav aria-label="Navegación de usuarios">
            <ul class="pagination" id="userPagination">
                <!-- Se generará dinámicamente con JavaScript -->
            </ul>
        </nav>
    </div>

    <!-- Modal de Registro/Edición de Usuario -->
    <div class="modal fade" id="modalRegistro" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formRegistro" enctype="multipart/form-data">
                    <input type="hidden" id="usuarioId" name="id_usuario">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">Registrar Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Campo de nombre -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                <i class="bi bi-person me-2"></i>Nombre:
                            </label>
                            <input type="text" id="nombre" name="nombre" class="form-control" required>
                        </div>
                        
                        <!-- Campo de correo -->
                        <div class="mb-3">
                            <label for="correo" class="form-label">
                                <i class="bi bi-envelope me-2"></i>Correo:
                            </label>
                            <input type="email" id="correo" name="correo" class="form-control" required>
                        </div>
                        
                        <!-- Campo de contraseña -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock me-2"></i>Contraseña:
                            </label>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Ingresa una contraseña de 6 caracteres">
                        </div>
                        
                        <!-- Campo de tipo de usuario -->
                        <div class="mb-3">
                            <label for="tipo_usuario" class="form-label">
                                <i class="bi bi-shield-check me-2"></i>Tipo de Usuario:
                            </label>
                            <select id="tipo_usuario" name="tipo_usuario" class="form-select" required>
                                <option value="">-- Selecciona un tipo --</option>
                                <option value="1">Admin</option>
                                <option value="2">Usuario</option>
                            </select>
                        </div>
                        
                        <!-- Campo de foto -->
                        <div class="mb-3">
                            <label for="foto_usuario" class="form-label">
                                <i class="bi bi-camera me-2"></i>Seleccionar Foto:
                            </label>
                            <input type="file" id="foto_usuario" name="foto_usuario" class="form-control"
                                accept="image/png, image/jpeg">
                            <div id="imagePreview" class="mt-3 text-center" style="display: none;">
                                <img id="previewImg" src="" alt="Vista previa" class="image-preview">
                            </div>
                        </div>
                        
                        <!-- Campo de lugar -->
                        <div class="mb-3">
                            <label for="id_lugar" class="form-label">
                                <i class="bi bi-geo-alt me-2"></i>Seleccionar Lugar:
                            </label>
                            <select id="id_lugar" name="id_lugar" class="form-select" required>
                                <option value="">-- Selecciona un lugar --</option>
                                @foreach($lugares as $lugar)
                                    <option value="{{ $lugar->id_lugar }}">{{ $lugar->nombre }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                <small class="text-muted">El lugar asignado determinará los permisos y accesos del usuario</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Ver Detalles de Usuario -->
    <div class="modal fade" id="modalVer" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalles del Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="row">
                        <div class="col-md-8">
                            <p><strong><i class="bi bi-person me-2"></i>Nombre:</strong> <span id="verNombre"></span></p>
                            <p><strong><i class="bi bi-envelope me-2"></i>Correo:</strong> <span id="verCorreo"></span></p>
                            <p><strong><i class="bi bi-shield-check me-2"></i>Tipo:</strong> <span id="verTipo"></span></p>
                            <p><strong><i class="bi bi-geo-alt me-2"></i>Lugar:</strong> <span id="verLugar"></span></p>
                        </div>
                        <div class="col-md-4 text-center">
                            <img id="verFoto" src="" alt="Foto del usuario" class="image-preview img-fluid">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        /*
         * Sistema de Gestión de Usuarios - FontTrack
         * Autor: Jesus Felipe Aviles
         * 
         * Script principal que maneja:
         * - CRUD completo de usuarios
         * - Sistema de búsqueda en tiempo real
         * - Paginación dinámica
         * - Validación de formularios
         * - Gestión de archivos de imagen
         * - Interfaz responsive
         */

        $(document).ready(function () {
            // Variables para el sistema de paginación
            let currentPage = 1;
            const itemsPerPage = 10;
            let filteredUsers = [];
            let allUsers = [];

            // Manejo del menú desplegable del perfil de usuario
            $('.user-profile').click(function (e) {
                e.stopPropagation();
                $('.user-dropdown').toggleClass('show');
            });

            // Cerrar el menú desplegable al hacer clic fuera
            $(document).click(function () {
                $('.user-dropdown').removeClass('show');
            });

            /**
             * Inicializa el array de usuarios desde la tabla HTML
             * Recopila todos los datos necesarios para búsqueda y paginación
             */
            function initializeUsers() {
                allUsers = [];
                $('#userTableBody tr').each(function () {
                    const row = $(this);
                    allUsers.push({
                        id: row.data('id'),
                        nombre: row.find('td:eq(0)').text(),
                        correo: row.find('td:eq(1)').text(),
                        tipo: row.find('td:eq(2)').text(),
                        foto: row.find('td:eq(3)').html(),
                        lugar: row.find('td:eq(4)').text(),
                        acciones: row.find('td:eq(5)').html(),
                        element: row[0].outerHTML
                    });
                });
                filteredUsers = [...allUsers];
                updatePagination();
                showPage(1);
            }

            /**
             * Sistema de búsqueda en tiempo real
             * Filtra usuarios por nombre, correo, tipo o lugar
             */
            $('#searchUsers').on('keyup', function () {
                const searchTerm = $(this).val().toLowerCase();

                if (searchTerm === '') {
                    filteredUsers = [...allUsers];
                } else {
                    filteredUsers = allUsers.filter(user => {
                        return user.nombre.toLowerCase().includes(searchTerm) ||
                            user.correo.toLowerCase().includes(searchTerm) ||
                            user.tipo.toLowerCase().includes(searchTerm) ||
                            user.lugar.toLowerCase().includes(searchTerm);
                    });
                }

                currentPage = 1;
                updatePagination();
                showPage(1);
            });

            /**
             * Muestra una página específica de usuarios
             * @param {number} page - Número de página a mostrar
             */
            function showPage(page) {
                currentPage = page;
                const startIndex = (page - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const pageUsers = filteredUsers.slice(startIndex, endIndex);

                $('#userTableBody').empty();
                pageUsers.forEach(user => {
                    const row = $(user.element);
                    $('#userTableBody').append(row);
                });

                // Reattach event listeners después de regenerar la tabla
                attachEventListeners();
                updatePaginationButtons();
            }

            /**
             * Actualiza la estructura de paginación
             * Genera los botones de navegación dinámicamente
             */
            function updatePagination() {
                const totalPages = Math.ceil(filteredUsers.length / itemsPerPage);
                let paginationHtml = '';

                // Botón anterior
                paginationHtml += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage - 1}">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>`;

                // Números de página con puntos suspensivos inteligentes
                for (let i = 1; i <= totalPages; i++) {
                    if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                        paginationHtml += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                            <a class="page-link" href="#" data-page="${i}">${i}</a>
                        </li>`;
                    } else if (i === currentPage - 3 || i === currentPage + 3) {
                        paginationHtml += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }

                // Botón siguiente
                paginationHtml += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${currentPage + 1}">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>`;

                $('#userPagination').html(paginationHtml);
            }

            /**
             * Actualiza los event listeners de los botones de paginación
             */
            function updatePaginationButtons() {
                $('#userPagination .page-link').off('click').on('click', function (e) {
                    e.preventDefault();
                    const page = parseInt($(this).data('page'));
                    if (page && page !== currentPage) {
                        showPage(page);
                    }
                });
            }

            /**
             * Adjunta event listeners a los botones de acción de cada fila
             * Se ejecuta cada vez que se regenera la tabla
             */
            function attachEventListeners() {
                // Event listener para ver detalles del usuario
                $('.btnVer').off('click').on('click', function () {
                    let id = $(this).data('id');
                    $.get(`/modal/user/${id}`, function (response) {
                        let data = response.data;
                        $('#verNombre').text(data.nombre);
                        $('#verCorreo').text(data.correo);
                        $('#verTipo').text(data.tipo_usuario == 1 ? 'Admin' : 'Usuario');
                        $('#verLugar').text(data.lugar ? data.lugar.nombre : 'Sin asignar');
                        let fotoUrl = data.foto_usuario_url || '{{ asset('img/usuario_default.png') }}';
                        $('#verFoto').attr('src', fotoUrl);
                        $('#modalVer').modal('show');
                    });
                });

                // Event listener para editar usuario
                $('.btnEditar').off('click').on('click', function () {
                    let id = $(this).data('id');
                    $.get(`/modal/edit_user/${id}`, function (response) {
                        let data = response.data;
                        let lugares = response.lugares;
                        
                        $('#modalTitle').text('Editar Usuario');
                        $('#usuarioId').val(data.id_usuario);
                        $('#nombre').val(data.nombre);
                        $('#correo').val(data.correo);
                        $('#tipo_usuario').val(data.tipo_usuario);
                        $('#password').val('');

                        // Poblar dinámicamente el select de lugares
                        $('#id_lugar').empty();
                        $('#id_lugar').append('<option value="">-- Selecciona un lugar --</option>');
                        
                        lugares.forEach(function(lugar) {
                            let selected = lugar.id_lugar == data.id_lugar ? 'selected' : '';
                            $('#id_lugar').append(`<option value="${lugar.id_lugar}" ${selected}>${lugar.nombre}</option>`);
                        });

                        // Mostrar imagen actual si existe
                        if (data.foto_usuario_url) {
                            $('#imagePreview').show();
                            $('#previewImg').attr('src', data.foto_usuario_url);
                        } else {
                            $('#imagePreview').hide();
                        }

                        $('#modalRegistro').modal('show');
                    }).fail(function() {
                        alert('Error al cargar los datos del usuario');
                    });
                });

                // Event listener para eliminar usuario
                $('.btnEliminar').off('click').on('click', function () {
                    let id = $(this).data('id');
                    if (confirm('¿Estás seguro de que quieres eliminar este usuario?')) {
                        $.ajax({
                            url: `/modal/delete_user/${id}`,
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (response) {
                                alert(response.message);
                                location.reload();
                            },
                            error: function() {
                                alert('Error al eliminar el usuario');
                            }
                        });
                    }
                });
            }

            /**
             * Manejo de vista previa de imagen
             * Muestra una previsualización cuando se selecciona un archivo
             */
            $('#foto_usuario').on('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#previewImg').attr('src', e.target.result);
                        $('#imagePreview').show();
                    };
                    reader.readAsDataURL(file);
                } else {
                    $('#imagePreview').hide();
                }
            });

            /**
             * Envío del formulario de registro/edición mediante AJAX
             * Maneja tanto la creación como la actualización de usuarios
             */
            $('#formRegistro').submit(function (e) {
                e.preventDefault();
                let usuarioId = $('#usuarioId').val();
                let formData = new FormData(this);
                let url = usuarioId ? `/modal/update_user/${usuarioId}` : `/modal/register_user`;
                let method = usuarioId ? 'PUT' : 'POST';

                // Para métodos PUT en FormData, se añade como campo oculto
                if (method === 'PUT') {
                    formData.append('_method', 'PUT');
                }

                $.ajax({
                    url: url,
                    type: 'POST', // Siempre POST para FormData
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        alert(response.message);
                        $('#modalRegistro').modal('hide');
                        location.reload();
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON?.errors || { general: 'Error al procesar la solicitud' };
                        let errorMsg = '';
                        $.each(errors, function (key, value) {
                            errorMsg += (Array.isArray(value) ? value.join(', ') : value) + '\n';
                        });
                        alert(errorMsg);
                    }
                });
            });

            /**
             * Inicialización del modal para nuevo usuario
             * Resetea el formulario y carga los lugares disponibles
             */
            $('#btnNuevoUsuario').click(function () {
                $('#modalTitle').text('Registrar Usuario');
                $('#formRegistro')[0].reset();
                $('#usuarioId').val('');
                $('#imagePreview').hide();
                
                // Cargar lugares dinámicamente para nuevo usuario
                $.get('/lugares/all', function(lugares) {
                    $('#id_lugar').empty();
                    $('#id_lugar').append('<option value="">-- Selecciona un lugar --</option>');
                    lugares.forEach(function(lugar) {
                        $('#id_lugar').append(`<option value="${lugar.id_lugar}">${lugar.nombre}</option>`);
                    });
                }).fail(function() {
                    // Fallback: mantener lugares existentes en HTML
                    console.log('No se pudieron cargar los lugares dinámicamente, usando los existentes');
                });
            });

            // Inicializar la aplicación
            initializeUsers();
        });
    </script>
</body>

</html>