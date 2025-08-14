<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BedController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\PatientPendencyController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes - require authentication
Route::middleware(['auth'])->group(function () {
    // Dashboard routes
    Route::get('/', [DashboardController::class, 'networkDashboard'])->name('dashboard');
    Route::get('/dashboard/network', [DashboardController::class, 'networkDashboard'])->name('dashboard.network');
    Route::get('/debug-network', function() {
        $user = auth()->user();
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            $networks = App\Models\Network::active()->with(['units.beds', 'units.patients', 'units.alerts'])->get();
        } else {
            $networks = collect();
        }
        $networkStats = $networks->map(function($network) {
            return [
                'network' => $network,
                'stats' => $network->network_stats
            ];
        });
        return view('debug-network', compact('networkStats'));
    });
    
    Route::get('/test-units', function() {
        $network = App\Models\Network::with('units')->first();
        return response()->json([
            'network_name' => $network->name,
            'units_count' => $network->units->count(),
            'units' => $network->units->map(function($unit) {
                return [
                    'id' => $unit->id,
                    'name' => $unit->name,
                    'code' => $unit->code,
                    'active' => $unit->active
                ];
            })
        ]);
    });
    Route::get('/dashboard/unit/{unit?}', [DashboardController::class, 'unitDashboard'])->name('dashboard.unit');
    Route::post('/dashboard/switch-unit', [DashboardController::class, 'switchUnit'])->name('dashboard.switch-unit');
    Route::get('/api/realtime-data', [DashboardController::class, 'getRealtimeData'])->name('api.realtime-data');
    
    // Profile routes
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

Route::get('/api/patients/search', [PatientController::class, 'search'])->name('api.patients.search');
Route::get('/api/patients/check-cpf', [PatientController::class, 'checkByCpf'])->name('api.patients.check-cpf');
Route::post('/patients/{patient}/link-to-unit', [PatientController::class, 'linkToUnit'])->name('patients.link-to-unit');

// Temporary debug routes - remove these in production
Route::get('/debug/transfer-destinations', function() {
    $user = auth()->user();
    if (!$user) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $networkId = null;
    if ($user->hasAnyRole(['super_admin', 'admin'])) {
        $networkId = session('current_network_context');
        if (!$networkId) {
            $firstNetwork = \App\Models\Network::first();
            if ($firstNetwork) {
                $networkId = $firstNetwork->id;
                session(['current_network_context' => $networkId]);
            }
        }
    } else {
        if ($user->unit_id && $user->unit) {
            $networkId = $user->unit->network_id;
        }
    }
    
    $destinations = \App\Models\TransferDestination::where('network_id', $networkId)
        ->where('active', true)
        ->limit(10)
        ->get();
        
    return response()->json([
        'user_id' => $user->id,
        'network_id' => $networkId,
        'destinations_count' => $destinations->count(),
        'destinations' => $destinations->toArray()
    ]);
})->middleware('auth');

Route::get('/debug/pendency-types', function() {
    $user = auth()->user();
    if (!$user) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $types = \App\Models\PendencyType::active()
        ->select('id', 'name', 'category', 'priority_default')
        ->limit(10)
        ->get();
        
    return response()->json([
        'user_id' => $user->id,
        'types_count' => $types->count(),
        'types' => $types->toArray()
    ]);
})->middleware('auth');

// Test page for APIs
Route::get('/test-apis', function() {
    return view('test-apis');
})->middleware('auth');

// Test route for pendency types (temporary - remove in production)
Route::get('/test/pendency-types', function() {
    $types = \App\Models\PendencyType::active()
        ->select('id', 'name', 'category', 'priority_default')
        ->orderBy('name')
        ->get();
    
    return response()->json([
        'status' => 'success',
        'data' => $types,
        'count' => $types->count(),
        'timestamp' => now()->toISOString()
    ]);
});

// Protected routes - require authentication and permissions
Route::middleware(['auth'])->group(function () {
    
    Route::prefix('beds')->name('beds.')->middleware('permission:beds.view')->group(function () {
        Route::get('/', [BedController::class, 'index'])->name('index');
        Route::get('/map', [BedController::class, 'map'])->name('map');
        Route::get('/{bed}', [BedController::class, 'show'])->name('show');
        Route::put('/{bed}/status', [BedController::class, 'updateStatus'])->name('update-status')->middleware('permission:beds.manage');
        Route::post('/{bed}/assign-patient', [BedController::class, 'assignPatient'])->name('assign-patient')->middleware('permission:beds.assign');
        Route::get('/api/available', [BedController::class, 'getAvailableBeds'])->name('api.available');
        Route::get('/{bed}/api', [BedController::class, 'getBedDetails'])->name('api.details');
    });

    Route::prefix('patients')->name('patients.')->middleware('permission:patients.view')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('index');
        Route::get('/create', [PatientController::class, 'create'])->name('create')->middleware('permission:patients.create');
        Route::post('/', [PatientController::class, 'store'])->name('store')->middleware('permission:patients.create');
        Route::get('/{patient}', [PatientController::class, 'show'])->name('show');
        Route::get('/{patient}/movements', [PatientController::class, 'getMovements'])->name('movements');
        Route::get('/{patient}/edit', [PatientController::class, 'edit'])->name('edit')->middleware('permission:patients.edit');
        Route::put('/{patient}', [PatientController::class, 'update'])->name('update')->middleware('permission:patients.edit');
        Route::post('/{patient}/admit', [PatientController::class, 'admit'])->name('admit')->middleware('permission:patients.admit');
        Route::post('/{patient}/transfer', [PatientController::class, 'transfer'])->name('transfer')->middleware('permission:patients.transfer');
        Route::post('/{patient}/discharge', [PatientController::class, 'discharge'])->name('discharge')->middleware('permission:patients.discharge');
    });

    Route::prefix('movements')->name('movements.')->group(function () {
        Route::get('/', [MovementController::class, 'index'])->name('index');
        Route::get('/patient/{patient}', [MovementController::class, 'getPatientMovements'])->name('patient');
        Route::get('/bed/{bed}', [MovementController::class, 'getBedMovements'])->name('bed');
        Route::get('/sector/{sector}/stats', [MovementController::class, 'getSectorStatistics'])->name('sector.stats');
    });

    Route::prefix('api/movements')->name('api.movements.')->group(function () {
        Route::get('/', [MovementController::class, 'getMovements'])->name('index');
    });

    // Transfer Destinations routes (Network level - only for admins)
    Route::prefix('transfer-destinations')->name('transfer-destinations.')->group(function () {
        Route::get('/', [App\Http\Controllers\TransferDestinationController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\TransferDestinationController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\TransferDestinationController::class, 'store'])->name('store');
        Route::get('/{transferDestination}', [App\Http\Controllers\TransferDestinationController::class, 'show'])->name('show');
        Route::get('/{transferDestination}/edit', [App\Http\Controllers\TransferDestinationController::class, 'edit'])->name('edit');
        Route::put('/{transferDestination}', [App\Http\Controllers\TransferDestinationController::class, 'update'])->name('update');
        Route::delete('/{transferDestination}', [App\Http\Controllers\TransferDestinationController::class, 'destroy'])->name('destroy');
    });

    // API for transfer destinations search
    Route::get('/api/transfer-destinations/search', [App\Http\Controllers\TransferDestinationController::class, 'search'])->name('api.transfer-destinations.search');

    // Patient Pendencies routes
    Route::prefix('patients/{patient}/pendencies')->name('patients.pendencies.')->group(function () {
        Route::get('/', [PatientPendencyController::class, 'getPatientPendencies'])->name('index');
        Route::post('/', [PatientPendencyController::class, 'store'])->name('store');
        Route::get('/stats', [PatientPendencyController::class, 'getPatientPendencyStats'])->name('stats');
    });

    Route::prefix('pendencies')->name('pendencies.')->group(function () {
        Route::get('/', [PatientPendencyController::class, 'index'])->name('index');
        Route::put('/{pendency}', [PatientPendencyController::class, 'update'])->name('update');
        Route::delete('/{pendency}', [PatientPendencyController::class, 'destroy'])->name('destroy');
    });

    // Pendency Types routes
    Route::prefix('pendency-types')->name('pendency-types.')->group(function () {
        Route::get('/', [App\Http\Controllers\PendencyTypeController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\PendencyTypeController::class, 'store'])->name('store');
        Route::get('/{pendencyType}', [App\Http\Controllers\PendencyTypeController::class, 'show'])->name('show');
        Route::put('/{pendencyType}', [App\Http\Controllers\PendencyTypeController::class, 'update'])->name('update');
        Route::delete('/{pendencyType}', [App\Http\Controllers\PendencyTypeController::class, 'destroy'])->name('destroy');
        Route::post('/{pendencyType}/toggle-status', [App\Http\Controllers\PendencyTypeController::class, 'toggleStatus'])->name('toggle-status');
    });

    // API route for getting pendency type details
    Route::get('/api/pendency-types/{pendencyType}', [App\Http\Controllers\PendencyTypeController::class, 'show'])->name('api.pendency-types.show');

    // API for pendency types
    Route::prefix('api/pendency-types')->name('api.pendency-types.')->group(function () {
        Route::get('/search', [PatientPendencyController::class, 'searchPendencyTypes'])->name('search');
        Route::post('/', [PatientPendencyController::class, 'createPendencyType'])->name('create');
    });
    
    Route::prefix('movements')->name('movements.')->group(function () {
        Route::get('/export', [MovementController::class, 'exportMovements'])->name('export');
    });

    Route::prefix('reports')->name('reports.')->middleware('permission:reports.view')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/network', [ReportController::class, 'networkReport'])->name('network');
    });

    Route::prefix('api/reports')->name('api.reports.')->middleware('permission:reports.view')->group(function () {
        Route::get('/occupancy', [ReportController::class, 'occupancyReport'])->name('occupancy');
        Route::get('/patient_stay', [ReportController::class, 'patientStayReport'])->name('patient_stay');
        Route::get('/epidemiological', [ReportController::class, 'epidemiologicalReport'])->name('epidemiological');
        Route::get('/transfers', [ReportController::class, 'transfersReport'])->name('transfers');
        Route::get('/pendencies', [ReportController::class, 'pendenciesReport'])->name('pendencies');
        Route::get('/performance', [ReportController::class, 'performanceReport'])->name('performance');
        Route::get('/deaths', [ReportController::class, 'deathsReport'])->name('deaths');
        Route::get('/discharges', [ReportController::class, 'dischargesReport'])->name('discharges');
        Route::get('/bed_turnover', [ReportController::class, 'bedTurnoverReport'])->name('bed_turnover');
        Route::get('/export', [ReportController::class, 'exportReport'])->name('export')->middleware('permission:reports.export');
    });
    
    // Network reports API routes
    Route::prefix('api/network-reports')->name('api.network-reports.')->middleware('permission:reports.view')->group(function () {
        Route::get('/epidemiological', [ReportController::class, 'networkEpidemiological'])->name('epidemiological');
        Route::get('/stay_duration', [ReportController::class, 'networkStayDuration'])->name('stay_duration');
        Route::get('/transfers', [ReportController::class, 'networkTransfers'])->name('transfers');
        Route::get('/pendencies', [ReportController::class, 'networkPendencies'])->name('pendencies');
    });

    Route::prefix('alerts')->name('alerts.')->middleware('permission:alerts.view')->group(function () {
        Route::get('/', [AlertController::class, 'index'])->name('index');
    });

    Route::prefix('api/alerts')->name('api.alerts.')->middleware('permission:alerts.view')->group(function () {
        Route::get('/dashboard', [AlertController::class, 'dashboard'])->name('dashboard');
        Route::get('/stats', [AlertController::class, 'getStats'])->name('stats');
        Route::post('/check', [AlertController::class, 'checkAndCreateAlerts'])->name('check')->middleware('permission:alerts.manage');
        Route::post('/{alert}/acknowledge', [AlertController::class, 'acknowledge'])->name('acknowledge')->middleware('permission:alerts.manage');
        Route::post('/{alert}/resolve', [AlertController::class, 'resolve'])->name('resolve')->middleware('permission:alerts.manage');
        Route::post('/{alert}/dismiss', [AlertController::class, 'dismiss'])->name('dismiss')->middleware('permission:alerts.manage');
        Route::post('/bulk', [AlertController::class, 'bulkAction'])->name('bulk')->middleware('permission:alerts.manage');
    });

    // User Management Routes
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
    });

    Route::prefix('api/users')->name('api.users.')->group(function () {
        Route::get('/', [UserController::class, 'apiIndex'])->name('index');
        Route::post('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password');
    });

    // Role Management Routes
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('/create', [RoleController::class, 'create'])->name('create');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::get('/permissions', [RoleController::class, 'permissions'])->name('permissions');
        Route::get('/{role}', [RoleController::class, 'show'])->name('show');
        Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit');
        Route::put('/{role}', [RoleController::class, 'update'])->name('update');
        Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy');
        Route::post('/{role}/duplicate', [RoleController::class, 'duplicate'])->name('duplicate');
        Route::post('/{role}/toggle-status', [RoleController::class, 'toggleStatus'])->name('toggle-status');
    });

    Route::prefix('api/roles')->name('api.roles.')->group(function () {
        Route::get('/', [RoleController::class, 'apiIndex'])->name('index');
        Route::get('/permissions/all', [RoleController::class, 'getPermissions'])->name('permissions');
        Route::get('/stats/usage', [RoleController::class, 'getStats'])->name('stats');
    });

    // Network Management Routes
    Route::prefix('networks')->name('networks.')->middleware('permission:networks.view')->group(function () {
        Route::get('/', [NetworkController::class, 'index'])->name('index');
        Route::get('/create', [NetworkController::class, 'create'])->name('create')->middleware('permission:networks.create');
        Route::post('/', [NetworkController::class, 'store'])->name('store')->middleware('permission:networks.create');
        Route::get('/{network}', [NetworkController::class, 'show'])->name('show');
        Route::get('/{network}/edit', [NetworkController::class, 'edit'])->name('edit')->middleware('permission:networks.edit');
        Route::put('/{network}', [NetworkController::class, 'update'])->name('update')->middleware('permission:networks.edit');
        Route::delete('/{network}', [NetworkController::class, 'destroy'])->name('destroy')->middleware('permission:networks.delete');
        
        // Bed management at network level
        Route::get('/beds/create', [NetworkController::class, 'createBeds'])->name('beds.create')->middleware('permission:networks.edit');
        Route::post('/beds', [NetworkController::class, 'storeBeds'])->name('beds.store')->middleware('permission:networks.edit');
    });

    Route::prefix('api/networks')->name('api.networks.')->middleware('permission:networks.view')->group(function () {
        Route::get('/', [NetworkController::class, 'getNetworks'])->name('index');
        Route::get('/{network}/stats', [NetworkController::class, 'getStats'])->name('stats');
        Route::post('/{network}/toggle-status', [NetworkController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:networks.edit');
    });

    // Unit Management Routes
    Route::prefix('units')->name('units.')->middleware('permission:units.view')->group(function () {
        Route::get('/', [UnitController::class, 'index'])->name('index');
        Route::get('/create', [UnitController::class, 'create'])->name('create')->middleware('permission:units.create');
        Route::post('/', [UnitController::class, 'store'])->name('store')->middleware('permission:units.create');
        Route::get('/{unit}', [UnitController::class, 'show'])->name('show');
        Route::get('/{unit}/edit', [UnitController::class, 'edit'])->name('edit')->middleware('permission:units.edit');
        Route::put('/{unit}', [UnitController::class, 'update'])->name('update')->middleware('permission:units.edit');
        Route::delete('/{unit}', [UnitController::class, 'destroy'])->name('destroy')->middleware('permission:units.delete');
        Route::post('/{unit}/switch', [UnitController::class, 'switchToUnit'])->name('switch');
    });

    Route::prefix('api/units')->name('api.units.')->middleware('permission:units.view')->group(function () {
        Route::get('/', [UnitController::class, 'getUnits'])->name('index');
        Route::get('/{unit}/stats', [UnitController::class, 'getStats'])->name('stats');
        Route::post('/{unit}/toggle-status', [UnitController::class, 'toggleStatus'])->name('toggle-status')->middleware('permission:units.edit');
        Route::get('/network/{network}', [UnitController::class, 'getNetworkUnits'])->name('network');
    });
});
