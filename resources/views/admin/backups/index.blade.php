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

        .backup-card {
            background: var(--stat-card-bg);
            border: 2px solid var(--stat-border);
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(74, 144, 226, 0.15);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .backup-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 48px rgba(74, 144, 226, 0.25);
        }

        .backup-header {
            padding: 15px 20px;
            border-bottom: 2px solid var(--stat-border);
        }

        .backup-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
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
            padding: 20px;
        }

        .backup-info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid rgba(135, 206, 250, 0.2);
        }

        .backup-info-item:last-child {
            border-bottom: none;
        }

        .backup-info-label {
            font-weight: 600;
            color: #2c5f7d;
        }

        .backup-info-value {
            font-weight: 500;
            color: #4a90e2;
        }

        .backup-actions {
            padding: 15px 20px;
            border-top: 2px solid var(--stat-border);
            background: rgba(135, 206, 250, 0.05);
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--stat-card-bg);
            border: 2px solid var(--stat-border);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 32px rgba(74, 144, 226, 0.1);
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

        .filters-card {
            background: var(--stat-card-bg);
            border: 2px solid var(--stat-border);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .quick-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn-backup {
            min-width: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 20px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .btn-backup-complete {
            background: linear-gradient(135deg, var(--backup-complete), #5dade2);
            color: white;
            border: none;
        }

        .btn-backup-differential {
            background: linear-gradient(135deg, var(--backup-differential), #3dd4ad);
            color: white;
            border: none;
        }

        .btn-backup-incremental {
            background: linear-gradient(135deg, var(--backup-incremental), #ffd54f);
            color: #212529;
            border: none;
        }

        .btn-backup:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .no-backups {
            text-align: center;
            padding: 50px 20px;
            color: #6c757d;
        }

        .no-backups-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .loading-spinner {
            text-align: center;
            padding: 40px;
        }

        .expired-notice {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--backup-expired);
            color: white;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .backup-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .backup-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                flex-direction: column;
            }

            .btn-backup {
                width: 100%;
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

        <!-- Acciones rápidas -->
        <div class="quick-actions">
            <button class="btn btn-primary" id="btnCreateComplete">
                <i class="fas fa-database me-2"></i>Completo
            </button>
            <button class="btn btn-info" id="btnCreateDifferential">
                <i class="fas fa-layer-group me-2"></i>Diferencial
            </button>
            <button class="btn btn-warning" id="btnCreateIncremental">
                <i class="fas fa-history me-2"></i>Incremental
            </button>

            <!-- Gestión USB -->
            <button class="btn btn-outline-primary" id="btnDetectUSB">
                <i class="fas fa-usb"></i> Detectar USB
            </button>
            <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalCreateUSBBackup">
                <i class="fas fa-save"></i> Crear en USB
            </button>
            <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalSyncToUSB">
                <i class="fas fa-sync-alt"></i> Sincronizar a USB
            </button>
            <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalImportFromUSB">
                <i class="fas fa-file-import"></i> Importar desde USB
            </button>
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

        <!-- Filtros -->
        <div class="filters-card">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Tipo de Backup</label>
                    <select class="form-select" id="filterType">
                        <option value="all">Todos los tipos</option>
                        <option value="complete">Completos</option>
                        <option value="differential">Diferenciales</option>
                        <option value="incremental">Incrementales</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" id="filterStatus">
                        <option value="all">Todos los estados</option>
                        <option value="completed">Completados</option>
                        <option value="pending">Pendientes</option>
                        <option value="failed">Fallidos</option>
                        <option value="restoring">Restaurando</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Ordenar por</label>
                    <select class="form-select" id="filterSort">
                        <option value="newest">Más recientes primero</option>
                        <option value="oldest">Más antiguos primero</option>
                        <option value="largest">Más grandes primero</option>
                        <option value="smallest">Más pequeños primero</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-outline-secondary w-100" id="btnApplyFilters">
                        <i class="fas fa-filter me-1"></i> Aplicar Filtros
                    </button>
                </div>
            </div>
        </div>

        <!-- Grid de backups -->
        <div id="backupsContainer">
            @if ($backups->count() > 0)
                <div class="backup-grid">
                    @foreach ($backups as $backup)
                        <div class="backup-card">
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
                                        {{ $backup->backup_date->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>

                            <div class="backup-body">
                                <div class="backup-info-item">
                                    <span class="backup-info-label">Archivo:</span>
                                    <span class="backup-info-value" title="{{ $backup->filename }}">
                                        {{ Str::limit($backup->filename, 20) }}
                                    </span>
                                </div>

                                <div class="backup-info-item">
                                    <span class="backup-info-label">Tamaño:</span>
                                    <span class="backup-info-value">
                                        {{ $backup->formatted_size }}
                                    </span>
                                </div>

                                <div class="backup-info-item">
                                    <span class="backup-info-label">Estado:</span>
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
                                    <span class="backup-info-label">Tablas:</span>
                                    <span class="backup-info-value">
                                        {{ $backup->tables_count }}
                                    </span>
                                </div>

                                <div class="backup-info-item">
                                    <span class="backup-info-label">Expira:</span>
                                    <span class="backup-info-value">
                                        @if ($backup->expires_at)
                                            {{ $backup->expires_at->format('d/m/Y H:i') }}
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

                                    @if ($backup->type == 'complete')
                                        <button class="btn btn-sm btn-outline-warning btn-restore-backup"
                                            data-id="{{ $backup->id }}" title="Restaurar">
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

                <!-- Paginación -->
                <div class="mt-4">
                    {{ $backups->appends(request()->query())->links('pagination::bootstrap-5') }}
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

    <!-- Modal para confirmar restauración -->
    <div class="modal fade" id="modalConfirmRestore" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                        Confirmar Restauración
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-radiation"></i>
                        <strong>¡ADVERTENCIA CRÍTICA!</strong>
                        <p class="mt-2 mb-0">
                            Al restaurar este backup, <strong>TODOS LOS DATOS ACTUALES SERÁN REEMPLAZADOS</strong>
                            por los datos del backup. Esta acción no se puede deshacer.
                        </p>
                    </div>

                    <div class="mb-3">
                        <p><strong>Backup a restaurar:</strong></p>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Archivo:</span>
                                <span id="restoreFileName"></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tamaño:</span>
                                <span id="restoreFileSize"></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Fecha creación:</span>
                                <span id="restoreFileDate"></span>
                            </li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <label for="restorePassword" class="form-label">
                            <i class="fas fa-key"></i> Contraseña de administrador:
                        </label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="restorePassword"
                                placeholder="Ingresa tu contraseña para confirmar" required>
                            <button class="btn btn-outline-secondary" type="button" id="btnToggleRestorePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted">Se requiere la contraseña del usuario administrador actual</small>
                    </div>

                    <div id="restoreError" class="alert alert-danger d-none">
                        <i class="fas fa-times-circle"></i>
                        <span id="restoreErrorMessage"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmRestore">
                        <i class="fas fa-redo"></i> Confirmar Restauración
                    </button>
                </div>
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
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        El sistema ejecutará automáticamente los backups según la siguiente programación.
                        Asegúrate de que el Task Scheduler de Windows esté configurado correctamente.
                    </div>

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

                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> Configuración del Task Scheduler (Windows)</h6>
                        <ol class="mb-0">
                            <li>Crea un archivo <code>backup_scheduler.bat</code> con este contenido:<br>
                                <code>@echo off<br>cd /d C:\xampp\htdocs\8vo\Platform<br>C:\xampp\php\php.exe artisan
                                    schedule:run</code>
                            </li>
                            <li>Abre el "Programador de tareas" de Windows</li>
                            <li>Crea una tarea básica que ejecute el archivo .bat cada minuto</li>
                            <li>Configura para ejecutar con privilegios elevados</li>
                        </ol>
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
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                                 <small>Archivo: ${response.backup.filename} (${response.backup.size})</small>`
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 1500);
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
                                    <button class="btn btn-warning" onclick="prepareRestoreBackup(${backup.id})" ${!backup.file_exists ? 'disabled' : ''}>
                                        <i class="fas fa-redo"></i> Restaurar
                                    </button>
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
                            $('#restoreFileName').text(response.backup.filename);
                            $('#restoreFileSize').text(response.backup.size);
                            $('#restoreFileDate').text(response.backup.backup_date);
                            $('#restorePassword').val('');
                            $('#restoreError').addClass('d-none');
                            $('#modalConfirmRestore').modal('show');
                        }
                    })
                    .fail(function(xhr) {
                        showNotification('error', 'Error al cargar información del backup');
                    });
            };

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

                if (!password) {
                    $('#restoreErrorMessage').text('La contraseña es requerida');
                    $('#restoreError').removeClass('d-none');
                    return;
                }

                const $btn = $(this);
                $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Restaurando...');

                $.post(`/admin/backups/restore/${currentBackupId}`, {
                        password: password
                    })
                    .done(function(response) {
                        if (response.success) {
                            $('#modalConfirmRestore').modal('hide');
                            showNotification('success',
                                `<i class="fas fa-check-circle"></i> ${response.message}<br>
                                 <small>La base de datos ha sido restaurada exitosamente.</small>`
                            );

                            setTimeout(() => {
                                window.location.reload();
                            }, 3000);
                        } else {
                            $('#restoreErrorMessage').text(response.message);
                            $('#restoreError').removeClass('d-none');
                            $btn.prop('disabled', false).html(
                                '<i class="fas fa-redo"></i> Confirmar Restauración');
                        }
                    })
                    .fail(function(xhr) {
                        const error = xhr.responseJSON?.message || 'Error al restaurar el backup';
                        $('#restoreErrorMessage').text(error);
                        $('#restoreError').removeClass('d-none');
                        $btn.prop('disabled', false).html(
                            '<i class="fas fa-redo"></i> Confirmar Restauración');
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
                    success: function(response) {
                        $('#modalConfirmDelete').modal('hide');
                        showNotification('success',
                            `<i class="fas fa-check-circle"></i> Backup eliminado exitosamente`
                            );

                        $(`.backup-card .btn-delete-backup[data-id="${currentBackupId}"]`)
                            .closest('.backup-card')
                            .fadeOut(300, function() {
                                $(this).remove();

                                if ($('.backup-card').length === 0) {
                                    showNoBackupsMessage();
                                }
                            });
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message ||
                        'Error al eliminar el backup';
                        showNotification('error', error);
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
        });
    </script>
@endsection
