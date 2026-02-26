<?php

/**
 * Archivo de rutas web de la aplicación
 * 
 * Este archivo contiene todas las rutas web de la aplicación Laravel para:
 * - Sistema de autenticación y sesiones
 * - Gestión de usuarios (CRUD completo)
 * - Gestión de materiales (vista administrativa y de usuario)
 * - Gestión de lugares/ubicaciones
 * - Sistema de reportes de fallas
 * - Sistema de notificaciones
 * - Gestión de vehículos
 * 
 * @package App\Routes
 * @version 2.0.0
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\MaterialUsuarioController;
use App\Http\Controllers\LugarController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\FallaController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\Admin\BackupController;
use App\Models\Lugar;

/**
 * RUTA DE INICIO
 */
Route::get('/', function () {
   return view('welcome');
});

/**
 * SISTEMA DE AUTENTICACIÓN
 */
Route::get('/login', function () {
   $lugares = Lugar::all();
   return view('login', compact('lugares'));
})->name('login.view');

Route::post('/login', [UsuarioController::class, 'login'])->name('login');
Route::post('/logout', [UsuarioController::class, 'logout'])->name('logout');

/**
 * DASHBOARD ADMINISTRATIVO
 */
Route::middleware(['auth', 'role:admin'])->group(function () {
   Route::get('/dashboard', function () {
      return view('dashboard');
   })->name('dashboard');
});

/**
 * ============================================
 * GRUPO DE RUTAS PARA BACKUPS - VERSIÓN CORREGIDA
 * ============================================
 */
Route::prefix('admin/backups')->name('admin.backups.')->group(function () {
    
    // ✅ RUTAS PÚBLICAS DE USB (SIN AUTENTICACIÓN PARA PRUEBA)
    Route::get('/usb-devices', [BackupController::class, 'usbDevices'])->name('usb-devices');
    Route::get('/usb-files/{driveLetter}', [BackupController::class, 'listUSBFiles'])->name('usb-files');
    Route::post('/create-usb', [BackupController::class, 'createToUSB'])->name('create-usb');
    Route::post('/sync-to-usb', [BackupController::class, 'syncToUSB'])->name('sync-to-usb');
    Route::post('/import-from-usb', [BackupController::class, 'importFromUSB'])->name('import-from-usb');
    
    // ✅ RUTAS PROTEGIDAS (SOLO ADMINISTRADORES)
    Route::middleware(['auth'])->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/create', [BackupController::class, 'create'])->name('create');
        
        // IMPORTANTE: Estas rutas deben ir ANTES de /{backup} para evitar conflictos
        Route::get('/stats', [BackupController::class, 'stats'])->name('stats');
        Route::get('/last-runs', [BackupController::class, 'lastRuns'])->name('last-runs');
        Route::post('/cleanup-expired', [BackupController::class, 'cleanupExpired'])->name('cleanup-expired');
        
        // Rutas con parámetro {backup} van al final
        Route::get('/download/{backup}', [BackupController::class, 'download'])->name('download');
        Route::post('/restore/{backup}', [BackupController::class, 'restore'])->name('restore');
        Route::delete('/{backup}', [BackupController::class, 'destroy'])->name('destroy');
        Route::get('/{backup}', [BackupController::class, 'show'])->name('show');
    });
});

    // Abrir carpeta de backups en explorador
Route::post('/admin/backups/open-folder', [App\Http\Controllers\Admin\BackupController::class, 'openFolder'])
    ->name('admin.backups.open-folder')
    ->middleware(['auth', 'verified']);

    Route::post('/restore/{backup}', [BackupController::class, 'restore'])
    ->name('restore');

/**
 * GESTIÓN DE USUARIOS
 */
Route::get('/users', [UsuarioController::class, 'index'])->name('users');
Route::get('/users/{id}', [UsuarioController::class, 'show'])->name('user_detail');
Route::post('/register_user', [UsuarioController::class, 'store'])->name('register_user');
Route::get('/edit_user/{id}', [UsuarioController::class, 'edit'])->name('edit_user');
Route::put('/update_user/{id}', [UsuarioController::class, 'update'])->name('update_user');
Route::delete('/delete_user/{id}', [UsuarioController::class, 'destroy'])->name('delete_user');

/**
 * GESTIÓN DE USUARIOS VÍA MODAL
 */
Route::prefix('modal')->group(function () {
   Route::get('/user/{id}', [UsuarioController::class, 'show'])->name('modal_show_user');
   Route::get('/edit_user/{id}', [UsuarioController::class, 'edit'])->name('modal_edit_user');
   Route::post('/register_user', [UsuarioController::class, 'store'])->name('modal_register_user');
   Route::put('/update_user/{id}', [UsuarioController::class, 'update'])->name('modal_update_user');
   Route::delete('/delete_user/{id}', [UsuarioController::class, 'destroy'])->name('modal_delete_user');
});

/**
 * GESTIÓN DE MATERIALES - ADMIN
 */
Route::prefix('materials')->name('materials.')->group(function () {
   Route::get('/', [MaterialController::class, 'index'])->name('index');
   Route::get('/export', [MaterialController::class, 'export'])->name('export');
   Route::get('/template', [MaterialController::class, 'downloadTemplate'])->name('template');
   Route::post('/', [MaterialController::class, 'store'])->name('store');
   Route::get('/{id}', [MaterialController::class, 'show'])->name('show');
   Route::get('/{id}/edit', [MaterialController::class, 'edit'])->name('edit');
   Route::put('/{id}', [MaterialController::class, 'update'])->name('update');
   Route::delete('/{id}', [MaterialController::class, 'destroy'])->name('destroy');
   Route::post('/{id}/aumentar', [MaterialController::class, 'aumentarExistencia'])->name('aumentar');
   Route::post('/import', [MaterialController::class, 'importCardex'])->name('import');
   Route::post('/reporte-falla', [MaterialController::class, 'crearReporteFalla'])->name('reporte-falla');
   Route::get('/pdf/falla/{id}', [MaterialController::class, 'mostrarPDFFalla'])->name('pdf.falla');
   Route::get('/vehiculos-lugar/{id_lugar}', [MaterialController::class, 'getVehiculosPorLugar'])->name('vehiculos.lugar');
   Route::get('/vehiculo-eco/{eco}', [MaterialController::class, 'getVehiculoPorEco'])->name('vehiculo.eco');
});

/**
 * RUTAS DE COMPATIBILIDAD
 */
Route::get('/materials', [MaterialController::class, 'index'])->name('materials');
Route::get('/edit_material/{id}', [MaterialController::class, 'edit']);

/**
 * GESTIÓN DE MATERIALES - USUARIO FINAL
 */
Route::middleware(['auth'])->group(function () {
   Route::get('/materiales', [MaterialUsuarioController::class, 'index'])->name('materiales.index');
   Route::get('/materiales/search', [MaterialUsuarioController::class, 'searchMaterials'])->name('materiales.search');
   Route::get('/materiales/export', [MaterialUsuarioController::class, 'export'])->name('materiales.export');
   Route::get('/materiales/{id}', [MaterialUsuarioController::class, 'show'])->name('materiales.show');
   Route::post('/usuario/update-name', [MaterialUsuarioController::class, 'updateName'])->name('usuario.update-name');
   Route::post('/usuario/update-password', [MaterialUsuarioController::class, 'updatePassword'])->name('usuario.update-password');
   Route::post('/usuario/update-photo', [MaterialUsuarioController::class, 'updatePhoto'])->name('usuario.update-photo');
});

/**
 * GESTIÓN DE LUGARES
 */
Route::prefix('lugares')->name('lugares.')->group(function () {
   Route::get('/', [LugarController::class, 'index'])->name('index');
   Route::get('/create', [LugarController::class, 'create'])->name('create');
   Route::post('/', [LugarController::class, 'store'])->name('store');
   Route::get('/{id_lugar}', [LugarController::class, 'show'])->name('show');
   Route::get('/{id_lugar}/edit', [LugarController::class, 'edit'])->name('edit');
   Route::put('/{id_lugar}', [LugarController::class, 'update'])->name('update');
   Route::delete('/{id_lugar}', [LugarController::class, 'destroy'])->name('destroy');
   Route::get('/{id}/usuarios', [MaterialUsuarioController::class, 'getUsersByPlace'])
        ->middleware('auth')
        ->name('usuarios');
});

/**
 * SISTEMA DE REPORTES DE FALLOS
 */
Route::get('/reporte', function () {
   return view('reporte_fallo');
})->name('reporte.form');

Route::post('/reporte', [ReporteController::class, 'enviar'])->name('reporte.enviar');

/**
 * SISTEMA DE FALLAS
 */
Route::prefix('fallas')->name('fallas.')->group(function () {
   Route::get('/', [FallaController::class, 'index'])->name('index');
   Route::get('/{id}', [FallaController::class, 'show'])->name('show');
   Route::post('/', [FallaController::class, 'store'])->name('store');
   Route::post('/enviar/{id}', [FallaController::class, 'enviar'])->name('enviar');
   Route::get('/pdf/{id}', [FallaController::class, 'pdf'])->name('pdf');
   Route::get('/materiales', [FallaController::class, 'getAllMaterials'])->name('materiales');
   Route::get('/search-materials', [FallaController::class, 'searchMaterials'])->name('search-materials');
});

/**
 * RUTAS ESPECIALES
 */
Route::get('/reportes', [FallaController::class, 'showReportes'])->name('reportes.index');
Route::post('/verificar-password', [FallaController::class, 'verificarPassword'])->name('verificar-password');
Route::get('/usuarios/admin', [FallaController::class, 'getUsuariosAdmin']);
Route::post('/verificar-password-usuario', [FallaController::class, 'verificarPasswordUsuario']);

/**
 * SISTEMA DE NOTIFICACIONES
 */
Route::middleware(['auth'])->group(function () {
   Route::post('/notificaciones', [NotificacionController::class, 'store'])->name('notificaciones.store');
   Route::get('/notificaciones/pendientes', [NotificacionController::class, 'getPendientes'])->name('notificaciones.pendientes');
   Route::get('/notificaciones/contador', [NotificacionController::class, 'getContador'])->name('notificaciones.contador');
   Route::get('/notificaciones/{id}', [NotificacionController::class, 'show'])->name('notificaciones.show');
   Route::post('/notificaciones/{id}/aprobar', [NotificacionController::class, 'aprobar'])->name('notificaciones.aprobar');
   Route::post('/notificaciones/{id}/rechazar', [NotificacionController::class, 'rechazar'])->name('notificaciones.rechazar');
   Route::get('/notificaciones/rechazadas/lista', [NotificacionController::class, 'getRechazadas'])->name('notificaciones.rechazadas');
   Route::delete('/notificaciones/rechazadas/limpiar', [NotificacionController::class, 'limpiarRechazadas'])->name('notificaciones.limpiar');
});

/**
 * GESTIÓN DE VEHÍCULOS
 */
Route::middleware(['auth'])->group(function () {
   Route::get('/vehiculos/search', [VehiculoController::class, 'search'])->name('vehiculos.search');
   Route::post('/vehiculos/import-excel', [VehiculoController::class, 'importExcel'])->name('vehiculos.import-excel');
   Route::get('/vehiculos/{id}/details', [MaterialUsuarioController::class, 'getVehicleById'])->name('vehiculos.details');
   Route::resource('vehiculos', VehiculoController::class);
});

/**
 * ============================================
 * RUTAS DE EMERGENCIA Y DIAGNÓSTICO (MANTENER)
 * ============================================
 */
Route::get('/emergencia-usb', function() {
    try {
        $usbManager = new App\Services\USBManager();
        $drives = $usbManager->detectUSBDrives();
        
        return response()->json([
            'success' => true,
            'usb_drives' => $drives,
            'count' => count($drives),
            'message' => 'EMERGENCIA - FUNCIONA'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
});

Route::get('/diagnostico-usb', function() {
    $resultados = [];
    
    // 1. Información del servidor
    $resultados['servidor'] = [
        'php_version' => phpversion(),
        'sistema' => PHP_OS,
        'usuario' => get_current_user(),
        'sapi' => php_sapi_name(),
        'disable_functions' => ini_get('disable_functions'),
    ];
    
    // 2. Funciones disponibles
    $resultados['funciones'] = [
        'shell_exec' => function_exists('shell_exec'),
        'exec' => function_exists('exec'),
        'system' => function_exists('system'),
        'passthru' => function_exists('passthru'),
        'proc_open' => function_exists('proc_open'),
    ];
    
    // 3. Prueba de shell_exec
    if (function_exists('shell_exec')) {
        $resultados['shell_exec_test'] = [];
        $test = shell_exec('echo test 2>&1');
        $resultados['shell_exec_test']['echo'] = $test ? trim($test) : 'FALLÓ';
        $dir = shell_exec('dir C:\\ 2>&1');
        $resultados['shell_exec_test']['dir'] = strlen($dir) > 0 ? 'OK (' . strlen($dir) . ' bytes)' : 'FALLÓ';
        $ps = shell_exec('powershell -Command "Get-Volume" 2>&1');
        $resultados['shell_exec_test']['powershell'] = strlen($ps) > 0 ? 'OK (' . strlen($ps) . ' bytes)' : 'FALLÓ';
        $wmic = shell_exec('wmic logicaldisk get caption 2>&1');
        $resultados['shell_exec_test']['wmic'] = strlen($wmic) > 0 ? 'OK (' . strlen($wmic) . ' bytes)' : 'FALLÓ';
    }
    
    // 4. Unidades disponibles
    $unidades = [];
    foreach (range('A', 'Z') as $letra) {
        $drive = $letra . ':';
        if (file_exists($drive)) {
            $unidades[] = $drive;
        }
    }
    $resultados['unidades'] = $unidades;
    
    // 5. Prueba D:
    $resultados['unidad_d'] = [
        'existe' => file_exists('D:\\'),
        'es_directorio' => is_dir('D:\\'),
        'es_escribible' => is_writable('D:\\'),
        'carpeta_backups' => is_dir('D:\\backups'),
    ];
    
    // 6. Prueba de escritura
    if (file_exists('D:\\')) {
        $testFile = 'D:\\diagnostico_' . time() . '.txt';
        $escritura = @file_put_contents($testFile, 'Prueba de escritura desde Laravel');
        $resultados['prueba_escritura'] = [
            'archivo' => $testFile,
            'exitoso' => $escritura !== false,
            'bytes' => $escritura,
        ];
        
        if ($escritura !== false) {
            @unlink($testFile);
            $resultados['prueba_escritura']['limpieza'] = 'OK';
        }
    }
    
    // 7. USBManager
    try {
        $usbManager = new \App\Services\USBManager();
        $drives = $usbManager->detectUSBDrives();
        $resultados['usbmanager'] = [
            'clase_existe' => true,
            'drives_detectados' => $drives->toArray(),
            'cantidad' => $drives->count(),
        ];
    } catch (\Exception $e) {
        $resultados['usbmanager'] = [
            'clase_existe' => false,
            'error' => $e->getMessage(),
            'archivo' => $e->getFile(),
            'linea' => $e->getLine(),
        ];
    }
    
    // 8. Logs
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file($logFile);
        $ultimosLogs = array_slice($logs, -20);
        $resultados['logs'] = $ultimosLogs;
    }
    
    return response()->json($resultados, 200, [], JSON_PRETTY_PRINT);
});