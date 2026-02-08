<!DOCTYPE html>
<html lang="es">

<head>
    <!-- 
    Sistema de Reportes de Fallas - FontTrack
    @author Gustavo Angel Cid Flores
    version 2.0.0
    Descripción: Interfaz completa para visualizar y gestionar reportes de fallas
    Incluye tabla avanzada con scroll, control de columnas, búsqueda,
    paginación y funcionalidades de exportación a PDF y envío por correo
    -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reportes de Fallas - FontTrack</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Enlaces a librerías externas -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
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

/* User profile optimizado */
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

.user-name {
    font-weight: 600;
    color: var(--dark-blue);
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

.user-dropdown i {
    margin-right: 10px;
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

h2 i {
    margin-right: 10px;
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

/* Alertas optimizadas */
.alert {
    border-radius: 15px;
    border: none;
    padding: 15px 20px;
    margin-bottom: 20px;
    border-left: 4px solid transparent;
}

.alert-warning {
    background: rgba(255, 193, 7, 0.1);
    color: #856404;
    border-left-color: #ffc107;
}

.alert-info {
    background: rgba(23, 162, 184, 0.1);
    color: #0c5460;
    border-left-color: #17a2b8;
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
    padding: 12px 15px;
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

.btn-outline-light {
    background: transparent;
    border: 2px solid var(--primary-blue);
    color: var(--primary-blue);
    border-radius: 12px;
    padding: 12px 20px;
    transition: all 0.2s ease;
}

.btn-outline-light:hover {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
}

/* Control de columnas */
.column-controls {
    background: var(--card-bg);
    padding: 15px;
    border-radius: 15px;
    margin-bottom: 20px;
    border: 2px solid var(--border-color);
}

.column-toggle {
    margin: 5px;
    padding: 8px 15px;
    border: 2px solid var(--border-color);
    background: var(--card-bg);
    color: var(--dark-blue);
    border-radius: 20px;
    font-size: 0.9rem;
    transition: all 0.2s ease;
    cursor: pointer;
}

.column-toggle.active {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    border-color: var(--primary-blue);
}

.column-toggle:hover {
    transform: translateY(-2px);
}

/* Tabla container */
.table-container {
    position: relative;
    margin-bottom: 30px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    background: var(--card-bg);
    border: 2px solid var(--border-color);
}

/* Scroll indicator */
.scroll-indicator {
    position: absolute;
    top: 10px;
    right: 10px;
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    z-index: 10;
    display: flex;
    align-items: center;
    gap: 5px;
}

.scroll-indicator.hidden {
    display: none;
}

/* Table wrapper */
.table-wrapper {
    overflow: auto;
    max-height: 70vh;
    min-height: 400px;
}

/* Estilos de scrollbar */
.table-wrapper::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.table-wrapper::-webkit-scrollbar-track {
    background: rgba(135, 206, 250, 0.1);
    border-radius: 4px;
}

.table-wrapper::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    border-radius: 4px;
}

/* Tabla optimizada */
.table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1800px;
}

.table thead {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    position: sticky;
    top: 0;
    z-index: 10;
}

.table th {
    padding: 15px 12px;
    font-weight: 600;
    text-align: center;
    white-space: nowrap;
    min-width: 120px;
    border-right: 1px solid rgba(255, 255, 255, 0.2);
}

.table th:last-child {
    border-right: none;
}

.table th i {
    margin-right: 5px;
}

.table td {
    padding: 12px;
    border-bottom: 1px solid rgba(135, 206, 250, 0.2);
    text-align: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 180px;
}

.table tbody tr {
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background: rgba(135, 206, 250, 0.1);
}

/* Columnas específicas */
.table td.col-acciones {
    position: sticky;
    right: 0;
    background: var(--card-bg);
    z-index: 5;
}

.table th.col-acciones {
    position: sticky;
    right: 0;
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    z-index: 15;
}

/* Celdas expandibles */
.expandable-cell {
    position: relative;
    cursor: pointer;
}

.expandable-cell .full-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: var(--dark-blue);
    color: white;
    padding: 10px;
    border-radius: 8px;
    min-width: 200px;
    max-width: 300px;
    white-space: normal;
    z-index: 100;
    box-shadow: var(--shadow-light);
}

.expandable-cell:hover .full-content {
    display: block;
}

/* Badges */
.badge {
    padding: 5px 10px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.85rem;
}

.badge-eco {
    background: linear-gradient(135deg, var(--secondary-blue), var(--light-blue));
    color: white;
}

.badge-placas {
    background: linear-gradient(135deg, #6c757d, #868e96);
    color: white;
}

.badge-cantidad {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
}

/* Botones optimizados */
.btn {
    font-weight: 700;
    border: 0;
    padding: 10px 15px;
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
    color: white;
}

.btn-info {
    background: linear-gradient(135deg, var(--secondary-blue), var(--light-blue));
    color: white;
}

.btn-info:hover {
    background: linear-gradient(135deg, #4d9dd2, #7bbee0);
    transform: translateY(-2px);
}

.btn-warning {
    background: linear-gradient(135deg, #ffc107, #ffb347);
    color: var(--dark-blue);
}

.btn-warning:hover {
    background: linear-gradient(135deg, #e0a800, #ffa726);
    transform: translateY(-2px);
}

.btn-danger {
    background: linear-gradient(135deg, #dc3545, #e25562);
    color: white;
}

.btn-danger:hover {
    background: linear-gradient(135deg, #c82333, #d92538);
    transform: translateY(-2px);
}

.btn-secondary {
    background: linear-gradient(135deg, #6c757d, #868e96);
    color: white;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #5a6268, #727b84);
    transform: translateY(-2px);
    color: white;
}

.btn-sm {
    padding: 8px 12px;
    font-size: 0.85rem;
}

/* Action buttons */
.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
    align-items: center;
}

.action-buttons .btn {
    width: 40px;
    height: 40px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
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

.pagination .disabled span {
    background: rgba(135, 206, 250, 0.1);
    color: rgba(44, 95, 125, 0.5);
    border-color: rgba(135, 206, 250, 0.2);
}

.pagination i {
    font-size: 1.2rem;
}

/* Modales optimizados */
.modal-content {
    border-radius: 20px;
    border: 2px solid var(--border-color);
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    box-shadow: var(--shadow-light);
}

.modal-header {
    background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
    color: white;
    border-radius: 20px 20px 0 0;
    padding: 20px;
}

.modal-header i {
    margin-right: 8px;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 20px;
    border-top: 2px solid var(--border-color);
}

.btn-close {
    filter: brightness(0) invert(1);
    opacity: 0.8;
}

.btn-close:hover {
    opacity: 1;
}

/* Formularios */
.form-control {
    border: 2px solid rgba(135, 206, 250, 0.4);
    border-radius: 12px;
    padding: 12px 15px;
    background: rgba(255, 255, 255, 0.9);
    color: var(--dark-blue);
    transition: all 0.2s ease;
    width: 100%;
}

.form-control:focus {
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

/* Estados de validación */
.is-valid {
    border-color: #28a745 !important;
}

.is-invalid {
    border-color: #dc3545 !important;
}

/* Loading state */
.loading {
    opacity: 0.6;
    pointer-events: none;
    position: relative;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid var(--primary-blue);
    border-top: 2px solid transparent;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Columnas ocultas */
.hidden-col {
    display: none !important;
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
    
    .search-input {
        padding: 10px 15px;
        font-size: 0.9rem;
    }
    
    .btn-outline-light {
        padding: 10px 15px;
        font-size: 0.9rem;
    }
    
    .table {
        min-width: 1400px;
    }
    
    .table th,
    .table td {
        padding: 8px 10px;
        font-size: 0.85rem;
        min-width: 100px;
    }
    
    .table th.col-acciones,
    .table td.col-acciones {
        position: static;
        min-width: auto;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .action-buttons .btn {
        width: 35px;
        height: 35px;
    }
    
    .column-toggle {
        padding: 6px 12px;
        font-size: 0.8rem;
        margin: 3px;
    }
    
    .scroll-indicator {
        font-size: 0.7rem;
        padding: 6px 12px;
    }
    
    .modal-dialog {
        margin: 10px;
    }
    
    .modal-content {
        border-radius: 15px;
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
    
    .btn {
        padding: 8px 16px;
        font-size: 0.85rem;
    }
    
    .user-profile img {
        width: 35px;
        height: 35px;
    }
    
    .user-name {
        display: none;
    }
}
</style>
</head>

<body>
    <!-- Barra de navegación principal -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Logo de la aplicación -->
            <img src="{{ asset('img/FontTrack.png') }}" alt="logo" width="100" height="70" class="logo me-2"
                onclick="location.href='{{ route('reportes.index') }}'">
            
            <!-- Botón de menú móvil -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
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
                        <a class="nav-link" href="{{ route('users') }}">
                            <i class="bi bi-people me-2"></i>Usuarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('vehiculos.index') }}">
                            <i class="bi bi-truck me-2"></i>Vehículos
                        </a>
                    </li>
                </ul>
                
                <!-- Perfil de usuario -->
                <div class="user-profile" onclick="$('.user-dropdown').toggleClass('show')">
                    <img src="{{ Auth::user()->foto_usuario_url ?? asset('img/usuario_default.png') }}" alt="Perfil">
                    <span class="user-name">{{ Auth::user()->nombre }}</span>
                    <i class="bi bi-chevron-down ms-2"></i>
                    <div class="user-dropdown">
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal (solo para usuarios con lugar asignado) -->
    @if(Auth::user()->id_lugar || Auth::user()->tipo_usuario == 1)
    <div class="container mt-3">
        <h2><i class="bi bi-exclamation-triangle me-3"></i>Reportes de Fallas - {{ Auth::user()->lugar->nombre ?? 'Todos los lugares' }}</h2>

        <!-- Contenedor del buscador -->
        <div class="search-container">
            <div class="row align-items-center">
                <div class="col-md-10">
                    <input type="text" id="searchFallas" class="search-input w-100"
                        placeholder="Buscar por lugar, conductor, descripción, ECO, placas, marca...">
                </div>
                <div class="col-md-2 text-center">
                    <button class="btn btn-outline-light w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Control de visibilidad de columnas -->
        <div class="column-controls">
            <h6 class="mb-3"><i class="bi bi-toggles me-2"></i>Mostrar/Ocultar Columnas:</h6>
            <div class="d-flex flex-wrap">
                <button class="btn btn-sm column-toggle active" data-column="lugar">Lugar</button>
                <button class="btn btn-sm column-toggle active" data-column="fecha">Fecha</button>
                <button class="btn btn-sm column-toggle active" data-column="conductor">Conductor</button>
                <button class="btn btn-sm column-toggle active" data-column="eco">ECO</button>
                <button class="btn btn-sm column-toggle active" data-column="placas">Placas</button>
                <button class="btn btn-sm column-toggle active" data-column="marca">Marca</button>
                <button class="btn btn-sm column-toggle active" data-column="anio">Año</button>
                <button class="btn btn-sm column-toggle active" data-column="km">KM</button>
                <button class="btn btn-sm column-toggle active" data-column="descripcion">Descripción</button>
                <button class="btn btn-sm column-toggle active" data-column="observaciones">Observaciones</button>
                <button class="btn btn-sm column-toggle active" data-column="material">Material</button>
                <button class="btn btn-sm column-toggle active" data-column="cantidad">Cant.</button>
                <button class="btn btn-sm column-toggle active" data-column="autorizado">Autorizado por</button>
                <button class="btn btn-sm column-toggle active" data-column="reviso">Revisó</button>
                <button class="btn btn-sm column-toggle active" data-column="reporta">Reporta</button>
                <button class="btn btn-sm column-toggle active" data-column="correo">Correo</button>
            </div>
        </div>

        <!-- Tabla de fallas con scroll horizontal y vertical -->
        <div class="table-container">
            <div class="scroll-indicator" id="scrollIndicator">
                <i class="bi bi-arrows-move"></i> Desplázate para ver más columnas
            </div>
            <div class="table-wrapper" id="tableWrapper">
                <table class="table table-hover" id="tablaFallas">
                    <thead>
                        <tr>
                            <th class="col-lugar"><i class="bi bi-geo-alt me-1"></i>Lugar</th>
                            <th class="col-fecha"><i class="bi bi-calendar me-1"></i>Fecha</th>
                            <th class="col-conductor"><i class="bi bi-person me-1"></i>Conductor</th>
                            <th class="col-eco"><i class="bi bi-truck me-1"></i>ECO</th>
                            <th class="col-placas"><i class="bi bi-123 me-1"></i>Placas</th>
                            <th class="col-marca"><i class="bi bi-building me-1"></i>Marca</th>
                            <th class="col-anio"><i class="bi bi-calendar-check me-1"></i>Año</th>
                            <th class="col-km"><i class="bi bi-speedometer me-1"></i>KM</th>
                            <th class="col-descripcion"><i class="bi bi-chat-text me-1"></i>Descripción</th>
                            <th class="col-observaciones"><i class="bi bi-clipboard me-1"></i>Observaciones</th>
                            <th class="col-material"><i class="bi bi-box me-1"></i>Material</th>
                            <th class="col-cantidad"><i class="bi bi-hash me-1"></i>Cant.</th>
                            <th class="col-autorizado"><i class="bi bi-check-circle me-1"></i>Autorizado por</th>
                            <th class="col-reviso"><i class="bi bi-eye me-1"></i>Revisó</th>
                            <th class="col-reporta"><i class="bi bi-person-up me-1"></i>Reporta</th>
                            <th class="col-correo"><i class="bi bi-envelope me-1"></i>Correo</th>
                            <th class="col-acciones"><i class="bi bi-gear me-1"></i>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="bodyFallas">
                        <!-- Iteración sobre las fallas del lugar del usuario -->
                        @foreach($fallas->where('id_lugar', Auth::user()->id_lugar) as $falla)
                            <tr data-id="{{ $falla->id }}">
                                <!-- Columna de lugar -->
                                <td class="col-lugar">
                                    <div class="expandable-cell">
                                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                        <span>{{ Str::limit(optional($falla->lugar)->nombre ?: 'N/A', 15) }}</span>
                                        @if(strlen(optional($falla->lugar)->nombre ?: '') > 15)
                                            <div class="full-content">{{ optional($falla->lugar)->nombre }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Columna de fecha -->
                                <td class="col-fecha">
                                    <i class="bi bi-calendar-event me-1 text-primary"></i>
                                    {{ $falla->fecha ?: 'N/A' }}
                                </td>
                                
                                <!-- Columna de conductor -->
                                <td class="col-conductor">
                                    <div class="expandable-cell">
                                        <i class="bi bi-person-circle me-1 text-success"></i>
                                        <span>{{ Str::limit($falla->nombre_conductor ?: 'N/A', 15) }}</span>
                                        @if(strlen($falla->nombre_conductor ?: '') > 15)
                                            <div class="full-content">{{ $falla->nombre_conductor }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Columna de ECO -->
                                <td class="col-eco">
                                    <span class="badge badge-eco">
                                        {{ $falla->eco ?: 'N/A' }}
                                    </span>
                                </td>
                                
                                <!-- Columna de placas -->
                                <td class="col-placas">
                                    <span class="badge badge-placas">
                                        {{ $falla->placas ?: 'N/A' }}
                                    </span>
                                </td>
                                
                                <!-- Resto de columnas de datos -->
                                <td class="col-marca">{{ $falla->marca ?: 'N/A' }}</td>
                                <td class="col-anio">{{ $falla->anio ?: 'N/A' }}</td>
                                <td class="col-km">{{ $falla->km ?: 'N/A' }}</td>
                                
                                <!-- Columna de descripción con tooltip expandible -->
                                <td class="col-descripcion">
                                    <div class="expandable-cell">
                                        <span>{{ Str::limit($falla->descripcion ?: 'N/A', 20) }}</span>
                                        @if(strlen($falla->descripcion ?: '') > 20)
                                            <div class="full-content">{{ $falla->descripcion }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Columna de observaciones con tooltip expandible -->
                                <td class="col-observaciones">
                                    <div class="expandable-cell">
                                        <span>{{ Str::limit($falla->observaciones ?: 'N/A', 20) }}</span>
                                        @if(strlen($falla->observaciones ?: '') > 20)
                                            <div class="full-content">{{ $falla->observaciones }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Columna de material con tooltip expandible -->
                                <td class="col-material">
                                    <div class="expandable-cell">
                                        <i class="bi bi-box-seam me-1 text-warning"></i>
                                        <span>{{ Str::limit($falla->material ?: 'N/A', 20) }}</span>
                                        @if(strlen($falla->material ?: '') > 20)
                                            <div class="full-content">{{ $falla->material }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Columna de cantidad -->
                                <td class="col-cantidad">
                                    <span class="badge badge-cantidad">{{ $falla->cantidad ?: '0' }}</span>
                                </td>
                                
                                <!-- Columnas de autorización y revisión -->
                                <td class="col-autorizado">
                                    <div class="expandable-cell">
                                        <span>{{ Str::limit($falla->autorizado_por ?: 'N/A', 15) }}</span>
                                        @if(strlen($falla->autorizado_por ?: '') > 15)
                                            <div class="full-content">{{ $falla->autorizado_por }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <td class="col-reviso">
                                    <div class="expandable-cell">
                                        <span>{{ Str::limit($falla->reviso_por ?: 'N/A', 15) }}</span>
                                        @if(strlen($falla->reviso_por ?: '') > 15)
                                            <div class="full-content">{{ $falla->reviso_por }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Columnas de quien reporta -->
                                <td class="col-reporta">
                                    <div class="expandable-cell">
                                        <span>{{ Str::limit($falla->nombre_usuario_reporta ?: 'N/A', 15) }}</span>
                                        @if(strlen($falla->nombre_usuario_reporta ?: '') > 15)
                                            <div class="full-content">{{ $falla->nombre_usuario_reporta }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <td class="col-correo">
                                    <div class="expandable-cell">
                                        <span>{{ Str::limit($falla->correo_usuario_reporta ?: 'N/A', 20) }}</span>
                                        @if(strlen($falla->correo_usuario_reporta ?: '') > 20)
                                            <div class="full-content">{{ $falla->correo_usuario_reporta }}</div>
                                        @endif
                                    </div>
                                </td>
                                
                                <!-- Columna de acciones (fija a la derecha) -->
                                <td class="col-acciones">
                                    <div class="action-buttons">
                                        <a href="{{ route('fallas.pdf', $falla->id) }}" class="btn btn-info btn-sm"
                                            title="Generar PDF">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </a>
                                        <button class="btn btn-warning btn-sm btnEnviar" data-id="{{ $falla->id }}"
                                            title="Enviar por correo">
                                            <i class="bi bi-envelope-fill"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        
                        <!-- Mensaje cuando no hay fallas -->
                        @if($fallas->where('id_lugar', Auth::user()->id_lugar)->count() == 0)
                            <tr>
                                <td colspan="17" class="text-center">No hay reportes de fallas registrados para tu lugar.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paginación -->
        <nav>
            <ul class="pagination" id="fallaPagination"></ul>
        </nav>
    </div>
    @else
    <!-- Mensaje para usuarios sin lugar asignado -->
    <div class="container mt-4">
        <div class="alert alert-warning text-center">
            <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
            <h4>Acceso Restringido</h4>
            <p>No tienes un lugar asignado para acceder a esta sección. Contacta al administrador para obtener acceso.</p>
        </div>
    </div>
    @endif

    <!-- Modal para enviar reporte por correo -->
    <div class="modal fade" id="modalEnviar" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form id="formEnviar" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-envelope-plus me-2"></i>Enviar Reporte por Correo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <input type="hidden" id="fallaId">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="bi bi-envelope me-2"></i>Correo de Destino
                        </label>
                        <input type="email" id="correoDestino" name="correo_destino"
                            class="form-control form-control-lg" placeholder="usuario@dominio.com" required>
                    </div>
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        El reporte será enviado como archivo PDF adjunto al correo especificado.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i>Enviar Reporte
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        /*
         * Sistema de Reportes de Fallas - FontTrack
         * 
         * Script principal que maneja:
         * - Tabla responsive con scroll horizontal y vertical
         * - Sistema de búsqueda en tiempo real
         * - Control de visibilidad de columnas
         * - Paginación dinámica
         * - Envío de reportes por correo
         * - Tooltips expandibles para contenido largo
         * - Indicadores visuales y efectos de transición
         */

        $(function () {
            // Variables de control de la tabla y paginación
            let all = $('#bodyFallas tr').toArray().map(r => ({ html: r.outerHTML, id: $(r).data('id') })),
                filtered = [...all], 
                current = 1, 
                perPage = 10;

            // Referencias a elementos del DOM
            const $tableWrapper = $('#tableWrapper');
            const $scrollIndicator = $('#scrollIndicator');

            /**
             * Verifica si es necesario mostrar el indicador de scroll horizontal
             */
            function checkScrollIndicator() {
                const wrapper = $tableWrapper[0];
                if (wrapper.scrollWidth > wrapper.clientWidth) {
                    $scrollIndicator.removeClass('hidden');
                } else {
                    $scrollIndicator.addClass('hidden');
                }
            }

            /**
             * Maneja la visibilidad del indicador de scroll basado en la posición
             */
            $tableWrapper.on('scroll', function () {
                if ($(this).scrollLeft() > 50) {
                    $scrollIndicator.fadeOut();
                } else {
                    $scrollIndicator.fadeIn();
                }
            });

            /**
             * Muestra una página específica de resultados con efecto de transición
             * @param {number} page - Número de página a mostrar
             */
            function showPage(page) {
                current = page;
                let start = (page - 1) * perPage, end = start + perPage;

                // Efecto de carga durante la transición
                $('#bodyFallas').addClass('loading');

                setTimeout(() => {
                    $('#bodyFallas').html(filtered.slice(start, end).map(u => u.html).join(''));
                    $('#bodyFallas').removeClass('loading');
                    renderPagination();
                    attachListeners();
                    applyColumnVisibility();
                    checkScrollIndicator();
                }, 150);
            }

            /**
             * Genera la estructura HTML de la paginación
             */
            function renderPagination() {
                let total = Math.ceil(filtered.length / perPage), nav = '';

                // Botón de página anterior
                nav += `<li class="page-item ${current === 1 ? 'disabled' : ''}">
                    <a class="page-link" data-page="${current - 1}" title="Página anterior">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>`;

                // Números de página con puntos suspensivos inteligentes
                for (let i = 1; i <= total; i++) {
                    if (i === 1 || i === total || (i >= current - 2 && i <= current + 2)) {
                        nav += `<li class="page-item ${i === current ? 'active' : ''}">
                            <a class="page-link" data-page="${i}" title="Página ${i}">${i}</a>
                        </li>`;
                    } else if (i === current - 3 || i === current + 3) {
                        nav += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    }
                }

                // Botón de página siguiente
                nav += `<li class="page-item ${current === total || total === 0 ? 'disabled' : ''}">
                    <a class="page-link" data-page="${current + 1}" title="Página siguiente">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>`;

                $('#fallaPagination').html(nav);
            }

            /**
             * Aplica la visibilidad de columnas basada en los toggles activos
             */
            function applyColumnVisibility() {
                $('.column-toggle').each(function () {
                    const column = $(this).data('column');
                    const isActive = $(this).hasClass('active');

                    if (isActive) {
                        $(`.col-${column}`).removeClass('hidden-col');
                    } else {
                        $(`.col-${column}`).addClass('hidden-col');
                    }
                });
                checkScrollIndicator();
            }

            /**
             * Maneja el toggle de visibilidad de columnas
             */
            $('.column-toggle').on('click', function () {
                $(this).toggleClass('active');
                applyColumnVisibility();
            });

            /**
             * Sistema de búsqueda en tiempo real con debouncing
             */
            let searchTimeout;
            $('#searchFallas').on('input', function () {
                clearTimeout(searchTimeout);
                const searchInput = $(this);

                searchTimeout = setTimeout(() => {
                    let q = searchInput.val().toLowerCase().trim();

                    if (q) {
                        // Filtrar resultados que coincidan con el término de búsqueda
                        filtered = all.filter(u => {
                            const html = u.html.toLowerCase();
                            return html.includes(q);
                        });
                        searchInput.removeClass('is-invalid').addClass('is-valid');
                    } else {
                        // Mostrar todos los resultados si no hay búsqueda
                        filtered = [...all];
                        searchInput.removeClass('is-valid is-invalid');
                    }

                    showPage(1);
                }, 300);
            });

            /**
             * Maneja los clics en los enlaces de paginación
             */
            $(document).on('click', '.page-link', function (e) {
                e.preventDefault();
                let p = +$(this).data('page');
                if (p > 0 && p <= Math.ceil(filtered.length / perPage)) {
                    showPage(p);
                }
            });

            // Inicialización del modal de envío de correo
            let modal = new bootstrap.Modal($('#modalEnviar'));

            /**
             * Adjunta event listeners a los elementos dinámicos de la tabla
             */
            function attachListeners() {
                /**
                 * Maneja el clic en el botón de enviar correo
                 */
                $('.btnEnviar').on('click', function () {
                    const fallaId = $(this).data('id');
                    $('#fallaId').val(fallaId);
                    $('#correoDestino').val('').removeClass('is-valid is-invalid');
                    modal.show();
                });
            }

            /**
             * Validación de email en tiempo real
             */
            $('#correoDestino').on('input', function () {
                const email = $(this).val();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (email && emailRegex.test(email)) {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                } else if (email) {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                } else {
                    $(this).removeClass('is-valid is-invalid');
                }
            });

            /**
             * Maneja el envío del formulario de correo
             */
            $('#formEnviar').on('submit', function (e) {
                e.preventDefault();

                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.html();

                // Estado de carga del botón
                submitBtn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Enviando...');

                let id = $('#fallaId').val();
                let to = $('#correoDestino').val();

                // Petición AJAX para enviar el correo
                $.post(
                    `{{ route('fallas.enviar', ['id' => '__ID']) }}`.replace('__ID', id),
                    {
                        correo_destino: to,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    }
                )
                    .done(function (json) {
                        // Mostrar mensaje de éxito con auto-dismiss
                        $('body').prepend(`
                        <div class="alert alert-success alert-dismissible fade show position-fixed" 
                             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>¡Éxito!</strong> ${json.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `);

                        modal.hide();

                        // Auto-remover alerta después de 5 segundos
                        setTimeout(() => {
                            $('.alert-success').fadeOut();
                        }, 5000);
                    })
                    .fail(function () {
                        // Mostrar mensaje de error con auto-dismiss
                        $('body').prepend(`
                        <div class="alert alert-error alert-dismissible fade show position-fixed" 
                             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Error:</strong> No se pudo enviar el correo. Inténtalo de nuevo.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `);

                        setTimeout(() => {
                            $('.alert-error').fadeOut();
                        }, 5000);
                    })
                    .always(function () {
                        // Restaurar estado original del botón
                        submitBtn.prop('disabled', false).html(originalText);
                    });
            });

            /**
             * Cerrar dropdown del perfil al hacer clic fuera
             */
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.user-profile').length) {
                    $('.user-dropdown').removeClass('show');
                }
            });

            /**
             * Actualizar indicador de scroll al redimensionar ventana
             */
            $(window).on('resize', function () {
                checkScrollIndicator();
            });

            // Inicialización de la aplicación
            attachListeners();
            applyColumnVisibility();
            showPage(1);
            checkScrollIndicator();
        });
    </script>
</body>

</html>