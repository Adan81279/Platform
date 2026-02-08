<!DOCTYPE html>
<html lang="es">

<head>
    <!-- 
    Sistema de Gestión de Lugares - FontTrack
    @author Jesús Felipe Avilez
    @author Gustavo Angel Cid Flores
    version 2.0.0
    Descripción: Interfaz para la administración de lugares del sistema,
    incluyendo registro, edición, visualización y eliminación de ubicaciones
    -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Lugares</title>
    
    <!-- Enlaces a librerías externas -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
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
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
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
    padding: 8px 16px;
    font-size: 0.9rem;
}

/* Alertas optimizadas */
.alert {
    border-radius: 15px;
    border: none;
    padding: 15px 20px;
    margin-bottom: 20px;
    border-left: 4px solid transparent;
}

.alert-success {
    background: rgba(40, 167, 69, 0.1);
    color: #155724;
    border-left-color: #28a745;
}

.alert i {
    margin-right: 8px;
}

/* Tabla optimizada */
.table-responsive {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow-light);
    background: var(--card-bg);
    border: 2px solid var(--border-color);
    margin-top: 20px;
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

.table th i {
    margin-right: 8px;
}

.table td {
    padding: 12px 15px;
    border-bottom: 1px solid rgba(135, 206, 250, 0.2);
    color: var(--dark-blue);
    vertical-align: middle;
}

.table td i {
    margin-right: 8px;
}

.table tbody tr {
    transition: background-color 0.2s ease;
}

.table tbody tr:hover {
    background: rgba(74, 144, 226, 0.05);
}

/* Contenedor de botones de acción */
.action-buttons {
    display: flex;
    gap: 8px;
}

.action-buttons .btn {
    width: 40px;
    height: 40px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

.action-buttons .btn i {
    font-size: 1.1rem;
    margin: 0;
}

/* Modales optimizados */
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

/* Controles de formulario */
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

/* Tarjeta de detalles */
.card {
    background: var(--card-bg);
    border: 2px solid var(--border-color);
    border-radius: 15px;
    transition: all 0.2s ease;
}

.card-body {
    padding: 20px;
}

.card-text {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
}

.card-text i {
    margin-right: 10px;
    min-width: 24px;
}

.card-text strong {
    min-width: 80px;
}

/* Responsive optimizado */
@media (max-width: 768px) {
    .container {
        padding: 1.5rem;
        width: 98%;
    }
    
    h2 {
        font-size: 1.5rem;
        flex-direction: column;
        text-align: center;
        gap: 5px;
    }
    
    h2 i {
        margin: 0;
    }
    
    .navbar {
        padding: 10px;
    }
    
    .nav-link {
        padding: 10px 15px !important;
        margin: 2px 0;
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
    
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
    
    .action-buttons .btn {
        width: 35px;
        height: 35px;
    }
    
    .card-text {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .card-text strong {
        min-width: auto;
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
    
    .table-responsive {
        margin: 10px -1rem;
        width: calc(100% + 2rem);
        border-radius: 0;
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
                        <a class="nav-link active" href="{{ route('users') }}">
                            <i class="bi bi-house me-2"></i>Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('materials') }}">
                            <i class="bi bi-box-seam me-2"></i>Materiales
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
    <div class="container mt-5">
        <h2 class="mb-4"><i class="bi bi-geo-alt me-3"></i>Lista de Lugares</h2>

        <!-- Botón para crear nuevo lugar -->
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalRegistro">
            <i class="bi bi-plus-circle me-2"></i>Nuevo Lugar
        </button>

        <!-- Mensaje de éxito -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <!-- Tabla de lugares -->
        <div class="table-responsive mt-3">
            <table class="table mt-3">
                <thead>
                    <tr>
                        <th><i class="bi bi-card-text me-2"></i>Nombre</th>
                        <th><i class="bi bi-map me-2"></i>Estado</th>
                        <th><i class="bi bi-gear me-2"></i>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lugares as $lugar)
                        <tr data-id="{{ $lugar->id_lugar }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                    <strong>{{ $lugar->nombre }}</strong>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-map-fill text-success me-2"></i>
                                    {{ $lugar->estado ?? 'Sin especificar' }}
                                </div>
                            </td>
                            <td>
                                <!-- Botones de acción para cada lugar -->
                                <div class="action-buttons">
                                    <button class="btn btn-info btn-sm btnVer" data-id="{{ $lugar->id_lugar }}"
                                        title="Ver detalles">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm btnEditar" data-id="{{ $lugar->id_lugar }}"
                                        title="Editar lugar">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm btnEliminar" data-id="{{ $lugar->id_lugar }}"
                                        title="Eliminar lugar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de Registro/Edición de Lugar -->
    <div class="modal fade" id="modalRegistro" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formLugar">
                    @csrf
                    <input type="hidden" id="lugarId">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-geo-alt-fill me-2"></i>Registrar / Editar Lugar
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Campo de nombre del lugar -->
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre:</label>
                            <input type="text" id="nombre" name="nombre" class="form-control" required>
                        </div>

                        <!-- Campo de estado del lugar -->
                        <div class="mb-3">
                            <label for="estado" class="form-label">Estado:</label>
                            <input type="text" id="estado" name="estado" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-2"></i>Cerrar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Ver Detalles del Lugar -->
    <div class="modal fade" id="modalVer" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-eye me-2"></i>Detalles del Lugar
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <p class="card-text">
                                        <i class="bi bi-card-text text-primary me-2"></i>
                                        <strong>Nombre:</strong>
                                        <span id="verNombre" class="ms-2"></span>
                                    </p>
                                    <p class="card-text">
                                        <i class="bi bi-map text-success me-2"></i>
                                        <strong>Estado:</strong>
                                        <span id="verEstado" class="ms-2"></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        /*
         * Sistema de Gestión de Lugares - FontTrack
         * Autor: Gustavo Angel Cid Flores
         * 
         * Script principal que maneja:
         * - CRUD completo de lugares (crear, leer, actualizar, eliminar)
         * - Modales interactivos para gestión de datos
         * - Validación de formularios
         * - Interfaz de usuario responsive
         * - Manejo de estados y mensajes
         */

        $(document).ready(function () {
            // Configuración inicial del token CSRF para peticiones AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            /**
             * Manejo del menú desplegable del perfil de usuario
             * Previene propagación del evento para evitar cierre automático
             */
            $('.user-profile').click(function (e) {
                e.stopPropagation();
                $('.user-dropdown').toggleClass('show');
            });

            /**
             * Cierra el menú desplegable al hacer clic fuera del área
             */
            $(document).click(function () {
                $('.user-dropdown').removeClass('show');
            });

            /**
             * Maneja la edición de un lugar existente
             * Carga los datos del lugar en el modal de edición
             */
            $('.btnEditar').click(function () {
                let id = $(this).data('id');
                
                // Petición AJAX para obtener datos del lugar
                $.get(`/lugares/${id}/edit`, function (response) {
                    $('#lugarId').val(response.data.id_lugar);
                    $('#nombre').val(response.data.nombre);
                    $('#estado').val(response.data.estado);
                    $('#modalRegistro').modal('show');
                }).fail(function() {
                    alert('Error al cargar los datos del lugar');
                });
            });

            /**
             * Maneja la visualización de detalles de un lugar
             * Muestra la información en un modal de solo lectura
             */
            $('.btnVer').click(function () {
                let id = $(this).data('id');
                
                // Petición AJAX para obtener detalles del lugar
                $.get(`/lugares/${id}`, function (response) {
                    $('#verNombre').text(response.data.nombre);
                    $('#verEstado').text(response.data.estado || 'Sin especificar');
                    $('#modalVer').modal('show');
                }).fail(function() {
                    alert('Error al cargar los detalles del lugar');
                });
            });

            /**
             * Maneja la eliminación de un lugar
             * Solicita confirmación antes de proceder
             */
            $('.btnEliminar').click(function () {
                let id = $(this).data('id');
                
                // Confirmación antes de eliminar
                if (confirm('¿Seguro que quieres eliminar este lugar?')) {
                    $.ajax({
                        url: `/lugares/${id}`,
                        type: 'DELETE',
                        success: function (response) {
                            alert(response.message);
                            location.reload(); // Recargar página para reflejar cambios
                        },
                        error: function (xhr) {
                            alert('Error al eliminar lugar: ' + xhr.responseText);
                        }
                    });
                }
            });

            /**
             * Maneja el envío del formulario de lugar (crear/editar)
             * Determina automáticamente si es creación o edición basado en el ID
             */
            $('#formLugar').submit(function (event) {
                event.preventDefault();
                
                let id = $('#lugarId').val();
                let url = id ? `/lugares/${id}` : `/lugares`;
                let method = id ? 'PUT' : 'POST';

                // Petición AJAX para guardar el lugar
                $.ajax({
                    url: url,
                    type: method,
                    data: $(this).serialize(),
                    success: function (response) {
                        alert(response.message);
                        location.reload(); // Recargar página para mostrar cambios
                    },
                    error: function (xhr) {
                        // Manejo de errores con mensaje específico
                        let errorMessage = 'Error al guardar';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            errorMessage += ': ' + xhr.responseText;
                        }
                        alert(errorMessage);
                    }
                });
            });

            /**
             * Limpia el formulario cuando se abre el modal para nuevo lugar
             */
            $('[data-bs-target="#modalRegistro"]').click(function() {
                if (!$(this).hasClass('btnEditar')) {
                    $('#formLugar')[0].reset();
                    $('#lugarId').val('');
                }
            });
        });
    </script>
</body>

</html>