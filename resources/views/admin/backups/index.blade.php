<!-- resources/views/admin/backups/index.blade.php -->
<!--
    ============================================================================
    PANEL DE ADMINISTRACIÓN DE BACKUPS - FONTTRACK SYSTEM
    ============================================================================
    
    Sistema completo de gestión de backups con soporte para:
    • Backups completos, diferenciales e incrementales
    • Programación automática según cronograma
    • Restauración y descarga de backups
    • Monitoreo de uso de disco
    • Gestión de retención y limpieza automática
    • Backups en USB (IDSG81 D:)
    
    @author Sistema de Backups FontTrack
    @version 2.0.0 - CON SOPORTE USB CORREGIDO
    ============================================================================
-->

@extends('admin.layouts.app')

@section('title', 'Gestión de Backups - FontTrack')

@section('styles')
    <style>
        :root {
            --backup-complete: #4a90e2;
            --backup-differential: #20c997;
            --backup-incremental: #ffc107;
            --backup-expired: #dc3545;
            --backup-pending: #6c757d;
            --backup-restoring: #6610f2;
            --stat-card-bg: rgba(255, 255, 255, 0.9);
            --stat-border: rgba(74, 144, 226, 0.2);
        }

        /* ================================================== */
        /* TARJETAS DE BACKUP MEJORADAS */
        /* ================================================== */
        .backup-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }

        .backup-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4a90e2, #20c997, #ffc107);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .backup-card:hover::before {
            opacity: 1;
        }

        .backup-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(74, 144, 226, 0.2);
        }

        .backup-header {
            padding: 18px 24px;
            background: linear-gradient(135deg, rgba(74, 144, 226, 0.05), rgba(32, 201, 151, 0.05));
            border-bottom: 1px solid rgba(74, 144, 226, 0.1);
        }

        .backup-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .badge-complete {
            background: linear-gradient(135deg, var(--backup-complete), #5dade2);
            color: white;
        }

        .badge-differential {
            background: linear-gradient(135deg, var(--backup-differential), #3dd4ad);
            color: white;
        }

        .badge-incremental {
            background: linear-gradient(135deg, var(--backup-incremental), #ffd54f);
            color: #212529;
        }

        .badge-expired {
            background: linear-gradient(135deg, var(--backup-expired), #e25562);
            color: white;
        }

        .badge-pending {
            background: linear-gradient(135deg, var(--backup-pending), #868e96);
            color: white;
        }

        .badge-restoring {
            background: linear-gradient(135deg, var(--backup-restoring), #8540f5);
            color: white;
        }

        .backup-body {
            padding: 24px;
            background: white;
        }

        .backup-info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: background 0.2s ease;
        }

        .backup-info-item:hover {
            background: rgba(74, 144, 226, 0.03);
            padding-left: 8px;
            padding-right: 8px;
            border-radius: 8px;
        }

        .backup-info-item:last-child {
            border-bottom: none;
        }

        .backup-info-label {
            font-weight: 600;
            color: #2c5f7d;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .backup-info-label i {
            opacity: 0.6;
            font-size: 0.85rem;
        }

        .backup-info-value {
            font-weight: 500;
            color: #4a90e2;
            font-size: 0.9rem;
        }

        .backup-actions {
            padding: 18px 24px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            background: linear-gradient(135deg, rgba(74, 144, 226, 0.03), rgba(32, 201, 151, 0.03));
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .backup-actions .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s ease;
            border-width: 1.5px;
        }

        .backup-actions .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* ================================================== */
        /* ESTILOS DE PAGINACIÓN */
        /* ================================================== */
        .pagination {
            gap: 5px;
            justify-content: center;
        }

        .pagination .page-item .page-link {
            border-radius: 10px !important;
            margin: 0 2px;
            border: none;
            padding: 0.5rem 1rem;
            color: #2c5f7d;
            background: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .pagination .page-item .page-link:hover {
            background: linear-gradient(135deg, #4a90e2, #5dade2);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(74, 144, 226, 0.3);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #4a90e2, #5dade2);
            color: white;
            border: none;
            box-shadow: 0 4px 10px rgba(74, 144, 226, 0.3);
        }

        .pagination .page-item.disabled .page-link {
            background: #f8f9fa;
            color: #6c757d;
            opacity: 0.6;
        }

        /* ================================================== */
        /* OTROS ESTILOS */
        /* ================================================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: none;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(74, 144, 226, 0.15);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2c5f7d;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .disk-usage-bar {
            height: 10px;
            background: rgba(135, 206, 250, 0.2);
            border-radius: 5px;
            overflow: hidden;
            margin-top: 10px;
        }

        .disk-usage-fill {
            height: 100%;
            border-radius: 5px;
            transition: width 0.5s ease;
        }

        .disk-usage-safe {
            background: linear-gradient(90deg, #28a745, #20c997);
        }

        .disk-usage-warning {
            background: linear-gradient(90deg, #ffc107, #ffb347);
        }

        .disk-usage-danger {
            background: linear-gradient(90deg, #dc3545, #e25562);
        }

        .no-backups {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .no-backups-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            opacity: 0.3;
            background: linear-gradient(135deg, #4a90e2, #20c997);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .loading-spinner {
            text-align: center;
            padding: 40px;
        }

        .expired-notice {
            position: absolute;
            top: 12px;
            right: 12px;
            background: linear-gradient(135deg, var(--backup-expired), #e25562);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .backup-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .backup-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .modal-xl-custom {
            max-width: 95%;
        }

        .table-backup-details th {
            background: linear-gradient(135deg, var(--backup-complete), #5dade2);
            color: white;
            border: none;
        }

        .progress-thin {
            height: 6px;
            border-radius: 3px;
        }

        /* Animación de entrada para nuevos backups */
        @keyframes slideInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .backup-card.new-entry {
            animation: slideInUp 0.5s ease-out;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <!-- Encabezado principal -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-2" style="color: #2c5f7d;">
                    <i class="fas fa-database me-2"></i>Gestión de Backups
                </h1>
                <p class="text-muted mb-0">Administra y monitorea los backups de la base de datos</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary" id="btnRefreshStats">
                    <i class="fas fa-sync-alt"></i> Actualizar
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalSchedule">
                    <i class="fas fa-calendar-alt"></i> Programación
                </button>
            </div>
        </div>

        <!-- Tarjetas de estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon text-primary">
                    <i class="fas fa-database"></i>
                </div>
                <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                <div class="stat-label">Total Backups</div>
                <div class="mt-3">
                    <small class="text-muted d-block">
                        <i class="fas fa-check-circle text-success me-1"></i>
                        Completos: {{ $stats['complete'] ?? 0 }}
                    </small>
                    <small class="text-muted d-block mt-1">
                        <i class="fas fa-layer-group text-info me-1"></i>
                        Diferenciales: {{ $stats['differential'] ?? 0 }}
                    </small>
                    <small class="text-muted d-block mt-1">
                        <i class="fas fa-history text-warning me-1"></i>
                        Incrementales: {{ $stats['incremental'] ?? 0 }}
                    </small>
                </div>
            </div>


            <div class="stat-card">
                <div class="stat-icon text-success">
                    <i class="fas fa-hdd"></i>
                </div>
                <div class="stat-value">{{ number_format($stats['total_size_mb'] ?? 0, 2) }} MB</div>
                <div class="stat-label">Espacio Usado</div>
                <div id="diskUsageContainer" class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Uso de disco:</small>
                        <small class="text-muted" id="diskPercent">Cargando...</small>
                    </div>
                    <div class="disk-usage-bar">
                        <div id="diskUsageFill" class="disk-usage-fill" style="width: 0%"></div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <small class="text-muted d-block">Libre: <span id="diskFree">-</span></small>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted d-block">Usado: <span id="diskUsed">-</span></small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon text-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value" id="nextBackupTime">--:--</div>
                <div class="stat-label">Próximo Backup</div>
                <div class="mt-3">
                    <small class="text-muted d-block">
                        <i class="fas fa-calendar-day text-primary me-1"></i>
                        Completo: Dom 02:00
                    </small>
                    <small class="text-muted d-block mt-1">
                        <i class="fas fa-sun text-info me-1"></i>
                        Diferencial: 23:00
                    </small>
                    <small class="text-muted d-block mt-1">
                        <i class="fas fa-history text-warning me-1"></i>
                        Incremental: 06:00, 12:00, 18:00, 00:00
                    </small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon text-danger">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <div class="stat-value">{{ $stats['expired_count'] ?? 0 }}</div>
                <div class="stat-label">Backups Expirados</div>
                <div class="mt-3">
                    <button class="btn btn-sm btn-outline-danger w-100" id="btnCleanupExpired">
                        <i class="fas fa-broom me-1"></i> Limpiar Expirados
                    </button>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Retención: Comp(30d), Dif(15d), Inc(7d)
                    </small>
                </div>
            </div>
        </div>

        <!-- ================================================== -->
        <!-- MINI VENTANA WIDGET - TIPOS DE BACKUP Y USB (CON BOTONES FUNCIONALES) -->
        <!-- ================================================== -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0" style="border-radius: 15px; background: #f8f9fa;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-primary p-2 me-2"
                                style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-database text-white" style="font-size: 0.8rem;"></i>
                            </div>
                            <h6 class="mb-0 fw-bold" style="color: #2c5f7d;">TIPOS DE RESPALDO</h6>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-primary btn-sm" id="btnCreateComplete" style="border-radius: 10px;">
                                <i class="fas fa-database me-1"></i> Completo
                            </button>
                            <button class="btn btn-info btn-sm" id="btnCreateDifferential" style="border-radius: 10px;">
                                <i class="fas fa-layer-group me-1"></i> Diferencial
                            </button>
                            <button class="btn btn-warning btn-sm" id="btnCreateIncremental" style="border-radius: 10px;">
                                <i class="fas fa-history me-1"></i> Incremental
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0" style="border-radius: 15px; background: #f8f9fa;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-success p-2 me-2"
                                style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-usb text-white" style="font-size: 0.8rem;"></i>
                            </div>
                            <h6 class="mb-0 fw-bold" style="color: #2c5f7d;">GESTIÓN USB</h6>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-outline-secondary btn-sm" id="btnDetectUSB"
                                style="border-radius: 10px;">
                                <i class="fas fa-search me-1"></i> Detectar
                            </button>
                            <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalCreateUSBBackup" style="border-radius: 10px;">
                                <i class="fas fa-plus me-1"></i> Crear
                            </button>
                            <button class="btn btn-outline-info btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalSyncToUSB" style="border-radius: 10px;">
                                <i class="fas fa-sync me-1"></i> Sincronizar
                            </button>
                            <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                data-bs-target="#modalImportFromUSB" style="border-radius: 10px;">
                                <i class="fas fa-file-import me-1"></i> Importar
                            </button>
                            <button class="btn btn-outline-dark btn-sm" id="btnOpenBackupFolder"
                                style="border-radius: 10px;">
                                <i class="fas fa-folder-open me-1"></i> Abrir Carpeta
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para crear backup en USB -->
        <div class="modal fade" id="modalCreateUSBBackup" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-usb me-2"></i>
                            Crear Backup en USB
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="formCreateUSBBackup">
                        @csrf
                        <div class="modal-body">
                            <div id="usbDevicesList">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                                    <p class="mt-2">Buscando dispositivos USB...</p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tipo de backup:</label>
                                <select class="form-select" name="type" id="usbBackupType">
                                    <option value="complete">Completo</option>
                                    <option value="differential">Diferencial</option>
                                    <option value="incremental">Incremental</option>
                                </select>
                            </div>

                            <div id="usbBackupError" class="alert alert-danger d-none">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span id="usbBackupErrorMessage"></span>
                            </div>

                            <div id="usbBackupProgress" style="display: none;">
                                <div class="alert alert-warning">
                                    <i class="fas fa-sync-alt fa-spin me-2"></i>
                                    Creando backup en USB, por favor espera...
                                </div>
                                <div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated"
                                        style="width: 100%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" id="btnCreateUSBBackup" disabled>
                                <i class="fas fa-play"></i> Iniciar Backup en USB
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal para sincronizar a USB -->
        <div class="modal fade" id="modalSyncToUSB" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-sync-alt me-2"></i>
                            Sincronizar Backup a USB
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar USB:</label>
                            <div id="syncUsbDevicesList">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin"></i>
                                    <p class="mt-2">Buscando dispositivos USB...</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Seleccionar backup local:</label>
                            <select class="form-select" id="selectBackupToSync">
                                <option value="">-- Selecciona un backup --</option>
                                @foreach ($backups->where('storage_device', 'local') as $backup)
                                    <option value="{{ $backup->id }}">
                                        {{ $backup->filename }} ({{ $backup->formatted_size }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="syncError" class="alert alert-danger d-none">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span id="syncErrorMessage"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="btnSyncToUSB">
                            <i class="fas fa-sync-alt"></i> Sincronizar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para importar desde USB -->
        <div class="modal fade" id="modalImportFromUSB" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-file-import me-2"></i>
                            Importar desde USB
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Seleccionar USB:</label>
                            <div id="importUsbDevicesList">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin"></i>
                                    <p class="mt-2">Buscando dispositivos USB...</p>
                                </div>
                            </div>
                        </div>

                        <div id="usbFilesList" style="display: none;">
                            <h6 class="mb-3">Archivos de backup en USB:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Archivo</th>
                                            <th>Tamaño</th>
                                            <th>Fecha</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="usbFilesTableBody">
                                        <!-- Archivos cargados via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="noUsbFiles" class="text-center" style="display: none;">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No hay archivos de backup en este dispositivo USB</p>
                        </div>

                        <div id="importError" class="alert alert-danger d-none">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span id="importErrorMessage"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================================================== -->
        <!-- FILTROS CON NUEVO DISEÑO -->
        <!-- ================================================== -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px; background: #f8f9fa;">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color: #2c5f7d; font-size: 0.9rem;">
                            <i class="fas fa-database me-1"></i> Tipo de Backup
                        </label>
                        <select class="form-select" id="filterType" style="border-radius: 10px; border: 1px solid #dee2e6;">
                            <option value="all">Todos los tipos</option>
                            <option value="complete">Completos</option>
                            <option value="differential">Diferenciales</option>
                            <option value="incremental">Incrementales</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color: #2c5f7d; font-size: 0.9rem;">
                            <i class="fas fa-check-circle me-1"></i> Estado
                        </label>
                        <select class="form-select" id="filterStatus" style="border-radius: 10px; border: 1px solid #dee2e6;">
                            <option value="all">Todos los estados</option>
                            <option value="completed">Completados</option>
                            <option value="pending">Pendientes</option>
                            <option value="failed">Fallidos</option>
                            <option value="restoring">Restaurando</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold" style="color: #2c5f7d; font-size: 0.9rem;">
                            <i class="fas fa-sort me-1"></i> Ordenar por
                        </label>
                        <select class="form-select" id="filterSort" style="border-radius: 10px; border: 1px solid #dee2e6;">
                            <option value="newest">Más recientes primero</option>
                            <option value="oldest">Más antiguos primero</option>
                            <option value="largest">Más grandes primero</option>
                            <option value="smallest">Más pequeños primero</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-primary w-100" id="btnApplyFilters" style="border-radius: 10px; padding: 0.6rem;">
                            <i class="fas fa-filter me-2"></i> Aplicar Filtros
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid de backups -->
        <div id="backupsContainer">
            @if ($backups->count() > 0)
                <div class="backup-grid">
                    @foreach ($backups as $backup)
                        <div class="backup-card" data-backup-id="{{ $backup->id }}">
                            @if ($backup->isExpired())
                                <div class="expired-notice">
                                    <i class="fas fa-exclamation-triangle"></i> Expirado
                                </div>
                            @endif

                            <div class="backup-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="backup-badge badge-{{ $backup->status }}">
                                            {{ $backup->formatted_type }}
                                        </span>
                                        @if ($backup->isExpired())
                                            <span class="backup-badge badge-expired ms-2">
                                                <i class="fas fa-clock"></i> Expirado
                                            </span>
                                        @endif
                                    </div>
                                    <small class="text-muted">
                                        {{ $backup->backup_date->timezone('America/Mexico_City')->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>

                            <div class="backup-body">
                                <div class="backup-info-item">
                                    <span class="backup-info-label">
                                        <i class="fas fa-file-alt"></i> Archivo:
                                    </span>
                                    <span class="backup-info-value" title="{{ $backup->filename }}">
                                        {{ Str::limit($backup->filename, 20) }}
                                    </span>
                                </div>

                                <div class="backup-info-item">
                                    <span class="backup-info-label">
                                        <i class="fas fa-hdd"></i> Tamaño:
                                    </span>
                                    <span class="backup-info-value">
                                        {{ $backup->formatted_size }}
                                    </span>
                                </div>

                                <div class="backup-info-item">
                                    <span class="backup-info-label">
                                        <i class="fas fa-info-circle"></i> Estado:
                                    </span>
                                    <span class="backup-info-value">
                                        @if ($backup->status == 'completed')
                                            <i class="fas fa-check-circle text-success"></i> Completado
                                        @elseif($backup->status == 'pending')
                                            <i class="fas fa-clock text-warning"></i> Pendiente
                                        @elseif($backup->status == 'failed')
                                            <i class="fas fa-times-circle text-danger"></i> Fallido
                                        @elseif($backup->status == 'restoring')
                                            <i class="fas fa-sync-alt text-primary"></i> Restaurando
                                        @endif
                                    </span>
                                </div>

                                <div class="backup-info-item">
                                    <span class="backup-info-label">
                                        <i class="fas fa-table"></i> Tablas:
                                    </span>
                                    <span class="backup-info-value">
                                        {{ $backup->tables_count }}
                                    </span>
                                </div>

                                <div class="backup-info-item">
                                    <span class="backup-info-label">
                                        <i class="fas fa-calendar-times"></i> Expira:
                                    </span>
                                    <span class="backup-info-value">
                                        @if ($backup->expires_at)
                                            {{ $backup->expires_at->timezone('America/Mexico_City')->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-muted">No expira</span>
                                        @endif
                                    </span>
                                </div>

                                @if ($backup->error_message)
                                    <div class="alert alert-danger mt-3 p-2">
                                        <small>
                                            <i class="fas fa-exclamation-triangle"></i>
                                            {{ Str::limit($backup->error_message, 100) }}
                                        </small>
                                    </div>
                                @endif
                            </div>

                            <div class="backup-actions">
                                <button class="btn btn-sm btn-outline-info btn-view-backup" data-id="{{ $backup->id }}"
                                    title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </button>

                                @if ($backup->status == 'completed' && $backup->fileExists())
                                    <button class="btn btn-sm btn-outline-success btn-download-backup"
                                        data-id="{{ $backup->id }}" title="Descargar">
                                        <i class="fas fa-download"></i>
                                    </button>
                                    
                                    {{-- BOTÓN DE RESTAURAR - SOLO PARA BACKUPS COMPLETOS --}}
                                    @if ($backup->type == 'complete')
                                        <button class="btn btn-sm btn-outline-warning btn-restore-backup"
                                            data-id="{{ $backup->id }}" title="Restaurar base de datos">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    @endif
                                @endif

                                <button class="btn btn-sm btn-outline-danger btn-delete-backup"
                                    data-id="{{ $backup->id }}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación con estilo mejorado - MOSTRANDO 6 BACKUPS POR PÁGINA -->
                <div class="mt-5 d-flex justify-content-center">
                    {{ $backups->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="no-backups">
                    <div class="no-backups-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h4 class="text-muted mb-3">No hay backups registrados</h4>
                    <p class="text-muted mb-4">Crea tu primer backup usando los botones de arriba</p>
                    <button class="btn btn-primary" id="btnCreateFirstBackup">
                        <i class="fas fa-plus me-2"></i> Crear Primer Backup
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal para ver detalles del backup -->
    <div class="modal fade" id="modalBackupDetails" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle me-2"></i>
                        Detalles del Backup
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="backupDetailsContent">
                    <!-- Contenido cargado via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para crear backup -->
    <div class="modal fade" id="modalCreateBackup" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCreateBackupTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formCreateBackup">
                    @csrf
                    <input type="hidden" name="type" id="backupType">
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <span id="backupDescription"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre del archivo (opcional):</label>
                            <input type="text" class="form-control" name="filename"
                                placeholder="Dejar en blanco para nombre automático">
                            <small class="text-muted">Se agregará automáticamente la fecha y extensión .sql</small>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="compress" id="compressBackup" checked>
                            <label class="form-check-label" for="compressBackup">
                                Comprimir archivo (.gz)
                            </label>
                            <small class="text-muted d-block">Reduce el tamaño del archivo hasta en 90%</small>
                        </div>

                        <div id="backupProgress" style="display: none;">
                            <div class="alert alert-warning">
                                <i class="fas fa-sync-alt fa-spin me-2"></i>
                                Creando backup, por favor espera...
                            </div>
                            <div class="progress progress-thin">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 100%">
                                </div>
                            </div>
                        </div>

                        <div id="backupError" class="alert alert-danger d-none">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span id="backupErrorMessage"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="btnConfirmCreate">
                            <i class="fas fa-play"></i> Iniciar Backup
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para confirmar eliminación -->
    <div class="modal fade" id="modalConfirmDelete" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-trash-alt text-danger me-2"></i>
                        Confirmar Eliminación
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>¿Estás seguro de eliminar este backup?</strong>
                        <p class="mt-2 mb-0">
                            Esta acción eliminará tanto el registro en la base de datos como el archivo físico.
                            No podrás recuperar este backup una vez eliminado.
                        </p>
                    </div>
                    <p><strong>Archivo:</strong> <span id="deleteFileName"></span></p>
                    <p><strong>Tamaño:</strong> <span id="deleteFileSize"></span></p>
                    <p><strong>Fecha creación:</strong> <span id="deleteFileDate"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmDelete">
                        <i class="fas fa-trash"></i> Eliminar Permanentemente
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para confirmar restauración -->
    <div class="modal fade" id="modalConfirmRestore" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Confirmar Restauración de Base de Datos
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- ADVERTENCIA CRÍTICA -->
                    <div class="alert alert-danger" style="border-left: 5px solid #dc3545;">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-radiation fa-3x text-danger me-3" style="animation: pulse 2s ease-in-out infinite;"></i>
                            <div>
                                <h5 class="alert-heading mb-2">
                                    <i class="fas fa-exclamation-circle"></i> 
                                    ¡ADVERTENCIA CRÍTICA!
                                </h5>
                                <p class="mb-2"><strong>Al restaurar este backup:</strong></p>
                                <ul class="mb-2">
                                    <li><strong>TODOS LOS DATOS ACTUALES SERÁN ELIMINADOS</strong></li>
                                    <li>La base de datos completa será reemplazada</li>
                                    <li>Los datos actuales se perderán permanentemente</li>
                                    <li>Esta acción NO se puede deshacer</li>
                                </ul>
                                <p class="mb-0 text-danger">
                                    <i class="fas fa-info-circle"></i> 
                                    <strong>Recomendación:</strong> Crea un backup actual antes de restaurar
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- INFORMACIÓN DEL BACKUP A RESTAURAR -->
                    <div class="card border-primary mb-3">
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-database me-2"></i>
                            Backup a Restaurar
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-file me-1"></i> Archivo:</strong><br>
                                        <span id="restoreFileName" class="text-primary"></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong><i class="fas fa-hdd me-1"></i> Tamaño:</strong><br>
                                        <span id="restoreFileSize"></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong><i class="fas fa-calendar me-1"></i> Fecha creación:</strong><br>
                                        <span id="restoreFileDate"></span>
                                    </p>
                                    <p class="mb-2">
                                        <strong><i class="fas fa-clock me-1"></i> Estado:</strong><br>
                                        <span class="badge bg-success">Listo para restaurar</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- VERIFICACIÓN DE CONTRASEÑA -->
                    <div class="card border-warning mb-3">
                        <div class="card-header bg-warning text-dark">
                            <i class="fas fa-shield-alt me-2"></i>
                            Verificación de Seguridad
                        </div>
                        <div class="card-body">
                            <p class="mb-3">
                                <i class="fas fa-info-circle text-primary"></i>
                                Para confirmar la restauración, ingresa tu contraseña de administrador:
                            </p>
                            <div class="mb-3">
                                <label for="restorePassword" class="form-label fw-bold">
                                    <i class="fas fa-key"></i> Contraseña de Administrador:
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" class="form-control" id="restorePassword"
                                        placeholder="Ingresa tu contraseña" required autocomplete="off">
                                    <button class="btn btn-outline-secondary" type="button" id="btnToggleRestorePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i>
                                    Se requiere la contraseña del usuario administrador actual
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- CHECKLIST DE CONFIRMACIÓN -->
                    <div class="card border-secondary">
                        <div class="card-header bg-secondary text-white">
                            <i class="fas fa-tasks me-2"></i>
                            Lista de Verificación
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="confirmUnderstand">
                                <label class="form-check-label" for="confirmUnderstand">
                                    ✓ Entiendo que todos los datos actuales serán eliminados
                                </label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="confirmBackup">
                                <label class="form-check-label" for="confirmBackup">
                                    ✓ He creado un backup de los datos actuales (o no lo necesito)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="confirmRestore">
                                <label class="form-check-label" for="confirmRestore">
                                    ✓ Estoy seguro de que quiero proceder con la restauración
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- MENSAJES DE ERROR -->
                    <div id="restoreError" class="alert alert-danger d-none mt-3">
                        <i class="fas fa-times-circle"></i>
                        <span id="restoreErrorMessage"></span>
                    </div>

                    <!-- PROGRESO DE RESTAURACIÓN -->
                    <div id="restoreProgress" class="mt-3" style="display: none;">
                        <div class="alert alert-warning">
                            <i class="fas fa-sync-alt fa-spin me-2"></i>
                            Restaurando base de datos, por favor espera...
                            <div class="mt-2">
                                <small>
                                    <i class="fas fa-info-circle"></i>
                                    Este proceso puede tardar varios minutos dependiendo del tamaño del backup.
                                    <strong>No cierres esta ventana ni recargues la página.</strong>
                                </small>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" 
                                 style="width: 100%"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-danger" id="btnConfirmRestore" disabled>
                        <i class="fas fa-redo me-1"></i> Confirmar Restauración
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para programación -->
    <div class="modal fade" id="modalSchedule" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-alt me-2"></i>
                        Programación de Backups
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-database me-2"></i>Backup Completo
                                </div>
                                <div class="card-body">
                                    <p><strong>Frecuencia:</strong> Semanal</p>
                                    <p><strong>Día y hora:</strong> Domingo 02:00 hrs</p>
                                    <p><strong>Retención:</strong> 30 días</p>
                                    <p><strong>Última ejecución:</strong> <span id="lastCompleteRun">--</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-success text-white">
                                    <i class="fas fa-layer-group me-2"></i>Backup Diferencial
                                </div>
                                <div class="card-body">
                                    <p><strong>Frecuencia:</strong> Diario</p>
                                    <p><strong>Hora:</strong> 23:00 hrs</p>
                                    <p><strong>Retención:</strong> 15 días</p>
                                    <p><strong>Última ejecución:</strong> <span id="lastDifferentialRun">--</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-warning text-dark">
                                    <i class="fas fa-history me-2"></i>Backup Incremental
                                </div>
                                <div class="card-body">
                                    <p><strong>Frecuencia:</strong> Cada 6 horas</p>
                                    <p><strong>Horarios:</strong> 06:00, 12:00, 18:00, 00:00 hrs</p>
                                    <p><strong>Retención:</strong> 7 días</p>
                                    <p><strong>Última ejecución:</strong> <span id="lastIncrementalRun">--</span></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-secondary text-white">
                                    <i class="fas fa-broom me-2"></i>Limpieza Automática
                                </div>
                                <div class="card-body">
                                    <p><strong>Frecuencia:</strong> Diario</p>
                                    <p><strong>Hora:</strong> 01:00 hrs</p>
                                    <p><strong>Acción:</strong> Elimina backups expirados</p>
                                    <p><strong>Última ejecución:</strong> <span id="lastCleanupRun">--</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            // Variables globales
            let currentBackupId = null;
            let nextBackupTimes = {
                complete: null,
                differential: null,
                incremental: null
            };

            // Configurar CSRF para todas las peticiones AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            /**
             * ================================================================
             * INICIALIZACIÓN DEL SISTEMA
             * ================================================================
             */
            function initBackupSystem() {
                loadDiskStats();
                loadLastBackupRuns();
                calculateNextBackupTimes();
                setupFilters();
                // Precargar USB devices
                loadUSBDevices();
            }

            /**
             * ================================================================
             * CARGA DE ESTADÍSTICAS Y DATOS
             * ================================================================
             */
            // En la función loadDiskStats():
            function loadDiskStats() {
                $.get('{{ route('admin.backups.stats') }}')
                    .done(function(response) {
                        if (response.success) {
                            updateDiskStats(response.stats);
                        }
                    })
                    .fail(function(xhr) {
                        console.error('Error loading disk stats:', xhr);
                        // Mostrar valores por defecto para no romper la UI
                        $('#diskPercent').text('0%');
                        $('#diskFree').text('0 GB');
                        $('#diskUsed').text('0 GB');
                    });
            }

            // En la función loadLastBackupRuns():
            function loadLastBackupRuns() {
                $.get('{{ route('admin.backups.last-runs') }}')
                    .done(function(response) {
                        if (response.success) {
                            $('#lastCompleteRun').text(response.last_complete || 'Nunca');
                            $('#lastDifferentialRun').text(response.last_differential || 'Nunca');
                            $('#lastIncrementalRun').text(response.last_incremental || 'Nunca');
                            $('#lastCleanupRun').text(response.last_cleanup || 'Nunca');
                        }
                    })
                    .fail(function(xhr) {
                        console.error('Error loading last runs:', xhr);
                        // Valores por defecto
                        $('#lastCompleteRun').text('Nunca');
                        $('#lastDifferentialRun').text('Nunca');
                        $('#lastIncrementalRun').text('Nunca');
                        $('#lastCleanupRun').text('Nunca');
                    });
            }

            function updateDiskStats(stats) {
                $('#diskPercent').text(stats.disk_percent + '%');
                $('#diskFree').text(stats.disk_free);
                $('#diskUsed').text(stats.disk_used);

                const fill = $('#diskUsageFill');
                fill.css('width', stats.disk_percent + '%');

                fill.removeClass('disk-usage-safe disk-usage-warning disk-usage-danger');
                if (stats.disk_percent < 70) {
                    fill.addClass('disk-usage-safe');
                } else if (stats.disk_percent < 90) {
                    fill.addClass('disk-usage-warning');
                } else {
                    fill.addClass('disk-usage-danger');
                }
            }

            function loadLastBackupRuns() {
                $.get('/admin/backups/last-runs')
                    .done(function(response) {
                        if (response.success) {
                            $('#lastCompleteRun').text(response.last_complete || 'Nunca');
                            $('#lastDifferentialRun').text(response.last_differential || 'Nunca');
                            $('#lastIncrementalRun').text(response.last_incremental || 'Nunca');
                            $('#lastCleanupRun').text(response.last_cleanup || 'Nunca');
                        }
                    })
                    .fail(function(xhr) {
                        console.error('Error loading last runs:', xhr);
                    });
            }

            function calculateNextBackupTimes() {
                const now = new Date();
                const hours = now.getHours();
                const minutes = now.getMinutes();

                let nextIncrementalHour = Math.ceil(hours / 6) * 6;
                if (nextIncrementalHour >= 24) nextIncrementalHour = 0;
                nextBackupTimes.incremental = `${nextIncrementalHour.toString().padStart(2, '0')}:00`;

                nextBackupTimes.differential = '23:00';
                if (hours >= 23 && minutes > 0) {
                    nextBackupTimes.differential = 'mañana 23:00';
                }

                const day = now.getDay();
                if (day === 0 && hours < 2) {
                    nextBackupTimes.complete = 'hoy 02:00';
                } else {
                    const daysUntilSunday = day === 0 ? 7 : 7 - day;
                    nextBackupTimes.complete = `en ${daysUntilSunday} días (Domingo 02:00)`;
                }

                $('#nextBackupTime').text(nextBackupTimes.incremental);
            }

            /**
             * ================================================================
             * FILTROS Y BÚSQUEDA
             * ================================================================
             */
            function setupFilters() {
                const urlParams = new URLSearchParams(window.location.search);
                $('#filterType').val(urlParams.get('type') || 'all');
                $('#filterStatus').val(urlParams.get('status') || 'all');
                $('#filterSort').val(urlParams.get('sort') || 'newest');

                $('#btnApplyFilters').click(applyFilters);
            }

            function applyFilters() {
                const type = $('#filterType').val();
                const status = $('#filterStatus').val();
                const sort = $('#filterSort').val();

                let url = '{{ route('admin.backups.index') }}?';

                if (type !== 'all') url += `type=${type}&`;
                if (status !== 'all') url += `status=${status}&`;
                if (sort !== 'newest') url += `sort=${sort}&`;

                url = url.replace(/&$/, '');
                window.location.href = url;
            }

            /**
             * ================================================================
             * CREACIÓN DE BACKUPS LOCALES
             * ================================================================
             */
            $('#btnCreateComplete, #btnCreateFirstBackup').click(function() {
                openCreateBackupModal('complete');
            });

            $('#btnCreateDifferential').click(function() {
                openCreateBackupModal('differential');
            });

            $('#btnCreateIncremental').click(function() {
                openCreateBackupModal('incremental');
            });

            function openCreateBackupModal(type) {
                const titles = {
                    complete: 'Backup Completo',
                    differential: 'Backup Diferencial',
                    incremental: 'Backup Incremental'
                };

                const descriptions = {
                    complete: 'Copia completa de toda la base de datos. Incluye todas las tablas y datos. Tiempo estimado: 1-5 minutos.',
                    differential: 'Copia de los cambios desde el último backup completo. Solo incluye datos nuevos o modificados.',
                    incremental: 'Copia de los cambios desde el último backup (completo, diferencial o incremental). El más rápido de generar.'
                };

                $('#modalCreateBackupTitle').text(titles[type]);
                $('#backupDescription').text(descriptions[type]);
                $('#backupType').val(type);

                $('#formCreateBackup')[0].reset();
                $('#backupProgress').hide();
                $('#backupError').addClass('d-none');
                $('#btnConfirmCreate').prop('disabled', false);

                $('#modalCreateBackup').modal('show');
            }

            $('#formCreateBackup').submit(function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const type = $('#backupType').val();

                $('#backupProgress').show();
                $('#btnConfirmCreate').prop('disabled', true);
                $('#backupError').addClass('d-none');

                $.ajax({
                    url: '{{ route('admin.backups.create') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            $('#modalCreateBackup').modal('hide');

                            // Agregar el nuevo backup dinámicamente al grid
                            addBackupToGrid(response.backup);

                            // Actualizar estadísticas
                            loadDiskStats();
                            loadLastBackupRuns();

                            // Mostrar notificación de éxito
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                                 <small>Archivo: ${response.backup.filename} (${response.backup.size})</small>`
                            );
                        } else {
                            showBackupError(response.message);
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || 'Error al crear el backup';
                        showBackupError(error);
                    }
                });
            });

            function showBackupError(message) {
                $('#backupProgress').hide();
                $('#btnConfirmCreate').prop('disabled', false);
                $('#backupErrorMessage').text(message);
                $('#backupError').removeClass('d-none');
            }

            /**
             * Agregar un nuevo backup al grid dinámicamente
             */
            function addBackupToGrid(backup) {
                // Si no existe el grid, crearlo
                if ($('.backup-grid').length === 0) {
                    $('#backupsContainer').html('<div class="backup-grid"></div>');
                }

                // Determinar clase de badge según el tipo
                const badgeClass = backup.type === 'complete' ? 'badge-complete' :
                    backup.type === 'differential' ? 'badge-differential' :
                    'badge-incremental';

                // Determinar ícono de estado
                let statusIcon = '';
                if (backup.status === 'completed') {
                    statusIcon = '<i class="fas fa-check-circle text-success"></i> Completado';
                } else if (backup.status === 'pending') {
                    statusIcon = '<i class="fas fa-clock text-warning"></i> Pendiente';
                } else if (backup.status === 'failed') {
                    statusIcon = '<i class="fas fa-times-circle text-danger"></i> Fallido';
                }

                // Crear el HTML del card
                const backupCard = `
                    <div class="backup-card" data-backup-id="${backup.id}" style="animation: slideInUp 0.5s ease;">
                        <div class="backup-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="backup-badge ${badgeClass}">
                                        ${backup.formatted_type}
                                    </span>
                                </div>
                                <small class="text-muted">
                                    ${backup.backup_date}
                                </small>
                            </div>
                        </div>

                        <div class="backup-body">
                            <div class="backup-info-item">
                                <span class="backup-info-label">
                                    <i class="fas fa-file-alt"></i> Archivo:
                                </span>
                                <span class="backup-info-value" title="${backup.filename}">
                                    ${backup.filename.substring(0, 20)}${backup.filename.length > 20 ? '...' : ''}
                                </span>
                            </div>

                            <div class="backup-info-item">
                                <span class="backup-info-label">
                                    <i class="fas fa-hdd"></i> Tamaño:
                                </span>
                                <span class="backup-info-value">
                                    ${backup.size}
                                </span>
                            </div>

                            <div class="backup-info-item">
                                <span class="backup-info-label">
                                    <i class="fas fa-info-circle"></i> Estado:
                                </span>
                                <span class="backup-info-value">
                                    ${statusIcon}
                                </span>
                            </div>

                            <div class="backup-info-item">
                                <span class="backup-info-label">
                                    <i class="fas fa-table"></i> Tablas:
                                </span>
                                <span class="backup-info-value">
                                    ${backup.tables_count}
                                </span>
                            </div>

                            <div class="backup-info-item">
                                <span class="backup-info-label">
                                    <i class="fas fa-calendar-times"></i> Expira:
                                </span>
                                <span class="backup-info-value">
                                    ${backup.expires_at || '<span class="text-muted">No expira</span>'}
                                </span>
                            </div>
                        </div>

                        <div class="backup-actions">
                            <button class="btn btn-sm btn-outline-info btn-view-backup" data-id="${backup.id}" title="Ver detalles">
                                <i class="fas fa-eye"></i>
                            </button>

                            ${backup.status === 'completed' && backup.file_exists ? `
                                <button class="btn btn-sm btn-outline-success btn-download-backup" data-id="${backup.id}" title="Descargar">
                                    <i class="fas fa-download"></i>
                                </button>
                                ${backup.type === 'complete' ? `
                                    <button class="btn btn-sm btn-outline-warning btn-restore-backup" data-id="${backup.id}" title="Restaurar">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                ` : ''}
                            ` : ''}

                            <button class="btn btn-sm btn-outline-danger btn-delete-backup" data-id="${backup.id}" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;

                // Agregar el card al principio del grid (más reciente primero)
                $('.backup-grid').prepend(backupCard);

                // Agregar animación CSS si no existe
                if (!$('#slideInUpAnimation').length) {
                    $('head').append(`
                        <style id="slideInUpAnimation">
                            @keyframes slideInUp {
                                from {
                                    transform: translateY(50px);
                                    opacity: 0;
                                }
                                to {
                                    transform: translateY(0);
                                    opacity: 1;
                                }
                            }
                        </style>
                    `);
                }
            }

            /**
             * ================================================================
             * GESTIÓN DE BACKUPS INDIVIDUALES
             * ================================================================
             */
            $(document).on('click', '.btn-view-backup', function() {
                const backupId = $(this).data('id');
                currentBackupId = backupId;

                $.get(`/admin/backups/${backupId}`)
                    .done(function(response) {
                        if (response.success) {
                            showBackupDetails(response.backup);
                        }
                    })
                    .fail(function(xhr) {
                        showNotification('error', 'Error al cargar detalles del backup');
                    });
            });

            function showBackupDetails(backup) {
                let tablesHtml = '';
                if (backup.tables_list && backup.tables_list.length > 0) {
                    tablesHtml = `
                        <div class="mt-3">
                            <h6>Tablas incluidas (${backup.tables_count}):</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-backup-details">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nombre de la tabla</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                    `;

                    backup.tables_list.forEach((table, index) => {
                        tablesHtml += `
                            <tr>
                                <td>${index + 1}</td>
                                <td><code>${table}</code></td>
                            </tr>
                        `;
                    });

                    tablesHtml += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                }

                const content = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nombre del archivo:</label>
                                <input type="text" class="form-control" value="${backup.filename}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipo:</label>
                                <input type="text" class="form-control" value="${backup.type}" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tamaño:</label>
                                <input type="text" class="form-control" value="${backup.size}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Base de datos:</label>
                                <input type="text" class="form-control" value="${backup.database}" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fecha de creación:</label>
                                <input type="text" class="form-control" value="${backup.backup_date}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fecha de expiración:</label>
                                <input type="text" class="form-control" value="${backup.expires_at}" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Estado:</label>
                                <input type="text" class="form-control" value="${backup.status}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Archivo físico:</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="${backup.file_exists ? 'Disponible' : 'No encontrado'}" readonly>
                                    <span class="input-group-text">
                                        <i class="fas ${backup.file_exists ? 'fa-check text-success' : 'fa-times text-danger'}"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Ruta completa:</label>
                        <input type="text" class="form-control" value="${backup.path || 'No disponible'}" readonly>
                    </div>
                    
                    ${tablesHtml}
                    
                    <div class="mt-4 text-center">
                        <div class="btn-group">
                            <button class="btn btn-success" onclick="downloadBackup(${backup.id})" ${!backup.file_exists ? 'disabled' : ''}>
                                <i class="fas fa-download"></i> Descargar
                            </button>
                            ${backup.type === 'complete' ? `
                                                <button class="btn btn-warning" onclick="prepareRestoreBackup(${backup.id})" ${!backup.file_exists ? 'disabled' : ''}>                                                </button>
                                            ` : ''}
                            <button class="btn btn-danger" onclick="prepareDeleteBackup(${backup.id})">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </div>
                    </div>
                `;

                $('#backupDetailsContent').html(content);
                $('#modalBackupDetails').modal('show');
            }

            window.downloadBackup = function(backupId) {
                window.location.href = `/admin/backups/download/${backupId}`;
            };

            window.prepareRestoreBackup = function(backupId) {
                currentBackupId = backupId;

                $.get(`/admin/backups/${backupId}`)
                    .done(function(response) {
                        if (response.success) {
                            // Verificar que sea un backup completo
                            if (response.backup.type !== 'Completo') {
                                showNotification('warning', 
                                    '<i class="fas fa-exclamation-triangle"></i> Solo se pueden restaurar backups completos.<br>' +
                                    '<small>Los backups diferenciales e incrementales requieren su backup completo base.</small>'
                                );
                                return;
                            }

                            $('#restoreFileName').text(response.backup.filename);
                            $('#restoreFileSize').text(response.backup.size);
                            $('#restoreFileDate').text(response.backup.backup_date);
                            $('#restorePassword').val('');
                            $('#restoreError').addClass('d-none');
                            $('#restoreProgress').hide();
                            
                            // Resetear checkboxes
                            $('#confirmUnderstand').prop('checked', false);
                            $('#confirmBackup').prop('checked', false);
                            $('#confirmRestore').prop('checked', false);
                            $('#btnConfirmRestore').prop('disabled', true);
                            
                            $('#modalConfirmRestore').modal('show');
                        }
                    })
                    .fail(function(xhr) {
                        showNotification('error', 'Error al cargar información del backup');
                    });
            };

            // Habilitar botón de restauración solo si todos los checkboxes están marcados
            $('#confirmUnderstand, #confirmBackup, #confirmRestore').change(function() {
                const allChecked = $('#confirmUnderstand').is(':checked') && 
                                 $('#confirmBackup').is(':checked') && 
                                 $('#confirmRestore').is(':checked');
                $('#btnConfirmRestore').prop('disabled', !allChecked);
            });

            // Limpiar modal al cerrar
            $('#modalConfirmRestore').on('hidden.bs.modal', function() {
                $('#restorePassword').val('');
                $('#restoreError').addClass('d-none');
                $('#restoreProgress').hide();
                $('#confirmUnderstand, #confirmBackup, #confirmRestore').prop('checked', false);
                $('#btnConfirmRestore').prop('disabled', true);
            });

            $('#btnToggleRestorePassword').click(function() {
                const passwordField = $('#restorePassword');
                const icon = $(this).find('i');

                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            $('#btnConfirmRestore').click(function() {
                const password = $('#restorePassword').val();

                // Validar contraseña
                if (!password) {
                    $('#restoreErrorMessage').text('La contraseña es requerida para confirmar la restauración');
                    $('#restoreError').removeClass('d-none');
                    $('#restorePassword').focus();
                    return;
                }

                // Confirmación final
                if (!confirm('¿Estás absolutamente seguro de restaurar este backup?\n\nTODOS los datos actuales serán eliminados permanentemente.')) {
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Restaurando...');
                $('#restoreError').addClass('d-none');
                $('#restoreProgress').show();

                $.ajax({
                    url: `/admin/backups/restore/${currentBackupId}`,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        password: password
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#restoreProgress').hide();
                            $('#modalConfirmRestore').modal('hide');
                            
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                                 <small><i class="fas fa-database"></i> Backup: ${response.backup.filename}</small><br>
                                 <small><i class="fas fa-calendar"></i> Fecha: ${response.backup.backup_date}</small><br>
                                 <small class="text-warning"><i class="fas fa-sync-alt fa-spin"></i> La página se recargará en 3 segundos...</small>`
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 3000);
                        } else {
                            $('#restoreProgress').hide();
                            $('#restoreErrorMessage').text(response.message);
                            $('#restoreError').removeClass('d-none');
                            $btn.prop('disabled', false).html(
                                '<i class="fas fa-redo"></i> Confirmar Restauración');
                        }
                    },
                    error: function(xhr) {
                        $('#restoreProgress').hide();
                        
                        let errorMsg = 'Error al restaurar el backup';
                        
                        if (xhr.status === 403) {
                            errorMsg = 'Contraseña incorrecta. Verifica tu contraseña de administrador.';
                        } else if (xhr.status === 404) {
                            errorMsg = 'El archivo de backup no existe en el sistema.';
                        } else if (xhr.status === 400) {
                            errorMsg = xhr.responseJSON?.message || 'Tipo de backup no válido para restauración.';
                        } else if (xhr.responseJSON?.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.statusText && xhr.statusText !== 'error') {
                            errorMsg = 'Error: ' + xhr.statusText;
                        }
                        
                        $('#restoreErrorMessage').text(errorMsg);
                        $('#restoreError').removeClass('d-none');
                        $btn.prop('disabled', false).html(
                            '<i class="fas fa-redo"></i> Confirmar Restauración');
                    }
                });
            });

            window.prepareDeleteBackup = function(backupId) {
                currentBackupId = backupId;

                $.get(`/admin/backups/${backupId}`)
                    .done(function(response) {
                        if (response.success) {
                            $('#deleteFileName').text(response.backup.filename);
                            $('#deleteFileSize').text(response.backup.size);
                            $('#deleteFileDate').text(response.backup.backup_date);
                            $('#modalConfirmDelete').modal('show');
                        }
                    })
                    .fail(function(xhr) {
                        showNotification('error', 'Error al cargar información del backup');
                    });
            };

            $('#btnConfirmDelete').click(function() {
                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Eliminando...');

                $.ajax({
                    url: `/admin/backups/${currentBackupId}`,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('#modalConfirmDelete').modal('hide');

                        if (response.success) {
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> Backup eliminado exitosamente`
                            );

                            // Remover el card del DOM con animación
                            $(`.backup-card[data-backup-id="${currentBackupId}"]`).fadeOut(300,
                                function() {
                                    $(this).remove();

                                    // Si no quedan backups, mostrar mensaje
                                    if ($('.backup-card').length === 0) {
                                        showNoBackupsMessage();
                                    }
                                });

                            // Actualizar estadísticas
                            loadDiskStats();
                            loadLastBackupRuns();
                        } else {
                            showNotification('error', response.message ||
                                'Error al eliminar el backup');
                        }
                    },
                    error: function(xhr) {
                        console.error('Error AJAX al eliminar:', xhr);

                        let errorMsg = 'Error al eliminar el backup';

                        // Manejar diferentes tipos de errores
                        if (xhr.status === 419) {
                            errorMsg =
                                'Tu sesión ha expirado. Por favor, recarga la página e intenta de nuevo.';
                        } else if (xhr.status === 403) {
                            errorMsg = 'No tienes permisos para eliminar este backup.';
                        } else if (xhr.status === 404) {
                            errorMsg = 'El backup no existe o ya fue eliminado.';
                        } else if (xhr.responseJSON?.message) {
                            errorMsg = xhr.responseJSON.message;
                        } else if (xhr.statusText && xhr.statusText !== 'error') {
                            errorMsg = 'Error: ' + xhr.statusText;
                        }

                        showNotification('error', errorMsg);
                        $('#modalConfirmDelete').modal('hide');
                        $btn.prop('disabled', false).html(
                            '<i class="fas fa-trash"></i> Eliminar Permanentemente');
                    }
                });
            });

            $(document).on('click', '.btn-download-backup', function() {
                const backupId = $(this).data('id');
                window.downloadBackup(backupId);
            });

            $(document).on('click', '.btn-restore-backup', function() {
                const backupId = $(this).data('id');
                window.prepareRestoreBackup(backupId);
            });

            $(document).on('click', '.btn-delete-backup', function() {
                const backupId = $(this).data('id');
                window.prepareDeleteBackup(backupId);
            });

            /**
             * ================================================================
             * LIMPIEZA Y MANTENIMIENTO
             * ================================================================
             */
            $('#btnCleanupExpired').click(function() {
                if (!confirm(
                        '¿Estás seguro de eliminar todos los backups expirados? Esta acción no se puede deshacer.'
                    )) {
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Limpiando...');

                $.post('/admin/backups/cleanup-expired')
                    .done(function(response) {
                        if (response.success) {
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                                 <small>Se eliminaron ${response.deleted_count} backups expirados.</small>`
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            showNotification('error', response.message);
                            $btn.prop('disabled', false).html(
                                '<i class="fas fa-broom"></i> Limpiar Expirados');
                        }
                    })
                    .fail(function(xhr) {
                        const error = xhr.responseJSON?.message || 'Error al limpiar backups';
                        showNotification('error', error);
                        $btn.prop('disabled', false).html(
                            '<i class="fas fa-broom"></i> Limpiar Expirados');
                    });
            });

            /**
             * ================================================================
             * FUNCIONALIDAD USB - VERSIÓN CORREGIDA
             * ================================================================
             */

            // Detectar dispositivos USB
            $('#btnDetectUSB').click(function() {
                $.get('{{ route('admin.backups.usb-devices') }}')
                    .done(function(response) {
                        if (response.success) {
                            if (response.usb_drives && response.usb_drives.length > 0) {
                                let message = '<strong>Dispositivos USB detectados:</strong><br>';
                                response.usb_drives.forEach(function(drive) {
                                    const freeGB = (drive.free_space / 1024 / 1024 / 1024)
                                        .toFixed(2);
                                    const totalGB = (drive.total_space / 1024 / 1024 / 1024)
                                        .toFixed(2);
                                    message +=
                                        `• ${drive.letter} - ${drive.name || 'Sin nombre'} (Libre: ${freeGB} GB / Total: ${totalGB} GB)<br>`;
                                });
                                showNotification('success', message);
                            } else {
                                showNotification('warning', 'No se detectaron dispositivos USB');
                            }
                        }
                    })
                    .fail(function(xhr) {
                        showNotification('error', 'Error al detectar dispositivos USB');
                    });
            });

            // Cargar dispositivos USB en modales - VERSIÓN CORREGIDA
            function loadUSBDevices() {
                $.get('{{ route('admin.backups.usb-devices') }}')
                    .done(function(response) {
                        if (response.success) {
                            renderUSBDevices(response.usb_drives);
                        } else {
                            renderUSBDevices([]);
                        }
                    })
                    .fail(function(xhr) {
                        console.error('Error loading USB devices:', xhr);
                        renderUSBDevices([]);
                    });
            }

            function renderUSBDevices(usbDrives) {
                let usbListHtml = '';

                if (!usbDrives || usbDrives.length === 0) {
                    usbListHtml = `
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            No hay dispositivos USB conectados.
                        </div>
                    `;
                    $('#btnCreateUSBBackup').prop('disabled', true);
                } else {
                    usbDrives.forEach(function(drive) {
                        const freeGB = (drive.free_space / 1024 / 1024 / 1024).toFixed(2);
                        const totalGB = (drive.total_space / 1024 / 1024 / 1024).toFixed(2);
                        const usedPercent = drive.used_percentage || 0;
                        const statusClass = drive.is_writable ? 'text-success' : 'text-danger';
                        const statusIcon = drive.is_writable ? 'fa-check-circle' : 'fa-times-circle';
                        const driveName = drive.name || 'Dispositivo USB';

                        usbListHtml += `
                            <div class="form-check mb-2">
                                <input class="form-check-input usb-drive-radio" 
                                    type="radio" 
                                    name="drive_letter" 
                                    id="usb_${drive.letter}" 
                                    value="${drive.letter}"
                                    ${!drive.is_writable ? 'disabled' : ''}>
                                <label class="form-check-label" for="usb_${drive.letter}">
                                    <strong>${drive.letter}</strong> - ${driveName}
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas ${statusIcon} ${statusClass} me-1"></i>
                                        ${drive.is_writable ? 'Escribible' : 'Solo lectura'} |
                                        Libre: ${freeGB} GB / Total: ${totalGB} GB |
                                        Usado: ${usedPercent}%
                                    </small>
                                    ${drive.backup_folder_exists ? 
                                        '<br><small class="text-success"><i class="fas fa-folder me-1"></i>Carpeta de backups disponible</small>' : 
                                        '<br><small class="text-warning"><i class="fas fa-folder-plus me-1"></i>Se crear\u00e1 carpeta de backups</small>'
                                    }
                                </label>
                            </div>
                        `;
                    });

                    $('#btnCreateUSBBackup').prop('disabled', false);
                }

                $('#usbDevicesList').html(usbListHtml);
                $('#syncUsbDevicesList').html(usbListHtml.replace(/name="drive_letter"/g,
                    'name="sync_drive_letter"').replace(/usb-drive-radio/g, 'sync-usb-drive-radio'));
                $('#importUsbDevicesList').html(usbListHtml.replace(/name="drive_letter"/g,
                    'name="import_drive_letter"').replace(/usb-drive-radio/g, 'import-usb-drive-radio'));
            }

            // Crear backup en USB - VERSIÓN CORREGIDA
            $('#formCreateUSBBackup').submit(function(e) {
                e.preventDefault();

                const driveLetter = $('input[name="drive_letter"]:checked').val();
                const type = $('#usbBackupType').val();

                if (!driveLetter) {
                    $('#usbBackupErrorMessage').text('Selecciona un dispositivo USB');
                    $('#usbBackupError').removeClass('d-none');
                    return;
                }

                $('#usbBackupProgress').show();
                $('#usbBackupError').addClass('d-none');
                $('#btnCreateUSBBackup').prop('disabled', true);

                $.ajax({
                    url: '{{ route('admin.backups.create-usb') }}',
                    type: 'POST',
                    data: {
                        drive_letter: driveLetter,
                        type: type,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#modalCreateUSBBackup').modal('hide');
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                                 <small>Dispositivo: ${driveLetter} | Archivo: ${response.backup?.filename || ''}</small>`
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            $('#usbBackupErrorMessage').text(response.message ||
                                'Error al crear backup');
                            $('#usbBackupError').removeClass('d-none');
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message ||
                            'Error al crear backup en USB';
                        $('#usbBackupErrorMessage').text(error);
                        $('#usbBackupError').removeClass('d-none');
                    },
                    complete: function() {
                        $('#usbBackupProgress').hide();
                        $('#btnCreateUSBBackup').prop('disabled', false);
                    }
                });
            });

            // Sincronizar a USB
            $('#btnSyncToUSB').click(function() {
                const driveLetter = $('input[name="sync_drive_letter"]:checked').val();
                const backupId = $('#selectBackupToSync').val();

                if (!driveLetter) {
                    $('#syncErrorMessage').text('Selecciona un dispositivo USB');
                    $('#syncError').removeClass('d-none');
                    return;
                }

                if (!backupId) {
                    $('#syncErrorMessage').text('Selecciona un backup para sincronizar');
                    $('#syncError').removeClass('d-none');
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sincronizando...');
                $('#syncError').addClass('d-none');

                $.post('{{ route('admin.backups.sync-to-usb') }}', {
                        drive_letter: driveLetter,
                        backup_id: backupId,
                        _token: '{{ csrf_token() }}'
                    })
                    .done(function(response) {
                        if (response.success) {
                            $('#modalSyncToUSB').modal('hide');
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                             <small>Backup copiado exitosamente al dispositivo USB</small>`
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            $('#syncErrorMessage').text(response.message);
                            $('#syncError').removeClass('d-none');
                        }
                    })
                    .fail(function(xhr) {
                        const error = xhr.responseJSON?.message || 'Error al sincronizar backup';
                        $('#syncErrorMessage').text(error);
                        $('#syncError').removeClass('d-none');
                    })
                    .always(function() {
                        $btn.prop('disabled', false).html(
                            '<i class="fas fa-sync-alt"></i> Sincronizar');
                    });
            });

            // Cargar archivos de USB
            $(document).on('change', '.import-usb-drive-radio', function() {
                if ($(this).is(':checked')) {
                    const driveLetter = $(this).val();
                    loadUSBFiles(driveLetter);
                }
            });

            function loadUSBFiles(driveLetter) {
                $('#usbFilesList').hide();
                $('#noUsbFiles').hide();
                $('#importError').addClass('d-none');

                $.get(`/admin/backups/usb-files/${driveLetter}`)
                    .done(function(response) {
                        if (response.success && response.files && response.files.length > 0) {
                            renderUSBFiles(response.files, driveLetter);
                        } else {
                            $('#noUsbFiles').show();
                        }
                    })
                    .fail(function(xhr) {
                        $('#importErrorMessage').text('Error al cargar archivos del USB');
                        $('#importError').removeClass('d-none');
                    });
            }

            function renderUSBFiles(files, driveLetter) {
                let tableHtml = '';

                files.forEach(function(file) {
                    const sizeMB = (file.size / 1024 / 1024).toFixed(2);
                    const date = new Date(file.modified).toLocaleString();

                    tableHtml += `
                        <tr>
                            <td>
                                <i class="fas ${file.is_backup ? 'fa-database text-primary' : 'fa-file text-muted'} me-2"></i>
                                ${file.name}
                            </td>
                            <td>${sizeMB} MB</td>
                            <td>${date}</td>
                            <td>
                                ${file.is_backup ? `
                                                    <button class="btn btn-sm btn-success btn-import-from-usb" 
                                                            data-drive="${driveLetter}" 
                                                            data-file="${file.name}">
                                                        <i class="fas fa-file-import"></i> Importar
                                                    </button>
                                                ` : `
                                                    <span class="text-muted">No es backup</span>
                                                `}
                            </td>
                        </tr>
                    `;
                });

                $('#usbFilesTableBody').html(tableHtml);
                $('#usbFilesList').show();
            }

            // Importar archivo desde USB
            $(document).on('click', '.btn-import-from-usb', function() {
                const driveLetter = $(this).data('drive');
                const filename = $(this).data('file');

                if (!confirm(`¿Importar "${filename}" desde ${driveLetter}?`)) {
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                $('#importError').addClass('d-none');

                $.post('{{ route('admin.backups.import-from-usb') }}', {
                        drive_letter: driveLetter,
                        filename: filename,
                        _token: '{{ csrf_token() }}'
                    })
                    .done(function(response) {
                        if (response.success) {
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                             <small>Archivo importado exitosamente al sistema</small>`
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
                        } else {
                            $('#importErrorMessage').text(response.message);
                            $('#importError').removeClass('d-none');
                            $btn.prop('disabled', false).html(
                                '<i class="fas fa-file-import"></i> Importar');
                        }
                    })
                    .fail(function(xhr) {
                        const error = xhr.responseJSON?.message || 'Error al importar archivo';
                        $('#importErrorMessage').text(error);
                        $('#importError').removeClass('d-none');
                        $btn.prop('disabled', false).html(
                            '<i class="fas fa-file-import"></i> Importar');
                    });
            });

            // Cargar USB al abrir modales
            $('#modalCreateUSBBackup').on('show.bs.modal', function() {
                loadUSBDevices();
            });

            $('#modalSyncToUSB').on('show.bs.modal', function() {
                loadUSBDevices();
            });

            $('#modalImportFromUSB').on('show.bs.modal', function() {
                loadUSBDevices();
            });

            // Actualizar estadísticas
            $('#btnRefreshStats').click(function() {
                const $btn = $(this);
                $btn.find('i').addClass('fa-spin');

                loadDiskStats();
                loadLastBackupRuns();

                setTimeout(() => {
                    $btn.find('i').removeClass('fa-spin');
                }, 1000);
            });

            // Mostrar mensaje cuando no hay backups
            function showNoBackupsMessage() {
                const content = `
                    <div class="no-backups">
                        <div class="no-backups-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <h4 class="text-muted mb-3">No hay backups registrados</h4>
                        <p class="text-muted mb-4">Crea tu primer backup usando los botones de arriba</p>
                        <button class="btn btn-primary" id="btnCreateFirstBackup">
                            <i class="fas fa-plus me-2"></i> Crear Primer Backup
                        </button>
                    </div>
                `;

                $('#backupsContainer').html(content);
                $('#btnCreateFirstBackup').click(function() {
                    openCreateBackupModal('complete');
                });
            }

            // Mostrar notificaciones
            function showNotification(type, message) {
                const alertClass = type === 'success' ? 'alert-success' :
                    type === 'error' ? 'alert-danger' :
                    type === 'warning' ? 'alert-warning' : 'alert-info';

                const notification = $(`
                    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
                        <div class="toast align-items-center text-white ${alertClass.replace('alert-', 'bg-')} border-0" role="alert">
                            <div class="d-flex">
                                <div class="toast-body">
                                    ${message}
                                </div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                            </div>
                        </div>
                    </div>
                `);

                $('body').append(notification);
                const toast = new bootstrap.Toast(notification.find('.toast')[0]);
                toast.show();

                setTimeout(() => {
                    notification.remove();
                }, 5000);
            }

            // Actualizar próximos backups cada minuto
            setInterval(calculateNextBackupTimes, 60000);

            // Inicializar el sistema
            initBackupSystem();

            /**
             * ================================================================
             * ABRIR CARPETA DE BACKUPS EN EXPLORADOR
             * ================================================================
             */
            $('#btnOpenBackupFolder').click(function() {
                $.ajax({
                    url: '{{ route('admin.backups.open-folder') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            showNotification('success',
                                `<i class="fas fa-folder-open"></i> ${response.message}`
                            );
                        } else {
                            showNotification('error', response.message ||
                                'Error al abrir la carpeta');
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = 'Error al comunicarse con el servidor';
                        if (xhr.responseJSON?.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        showNotification('error', errorMsg);
                    }
                });
            });
        });
    </script>
@endsection