<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Controllers Auth & Transaksi
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Transaction\TimesheetController;
use App\Http\Controllers\Transaction\ApprovalController; 

// Controllers Dashboard
use App\Http\Controllers\Dashboard\ForemanDashboardController;
use App\Http\Controllers\Dashboard\SpvDashboardController; 
use App\Http\Controllers\Dashboard\ManagerDashboardController;
use App\Http\Controllers\Dashboard\VendorDashboardController;
use App\Http\Controllers\Master\HeavyEquipmentController; 
use App\Http\Controllers\Master\OperatorController; // Tambahan Master Operator

// Controller Lain
use App\Http\Controllers\Report\PrintController;
use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\VerifyController;

use App\Http\Controllers\Vendor\HeavyEquipmentController as VendorEquipmentController;
use App\Http\Controllers\Vendor\StoringController as VendorStoringController;
use App\Http\Middleware\CheckRole;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Developer\UserController as DeveloperUserController;
use App\Http\Controllers\Developer\VendorController as DeveloperVendorController;
// --- 1. HALAMAN DEPAN (REDIRECTOR) ---
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        
        if ($role == 'developer') return redirect('/developer/users'); 
        if ($role == 'manager') return redirect('/dashboard/manager');
        if ($role == 'spv') return redirect('/dashboard/spv');
        if ($role == 'vendor') return redirect('/dashboard/vendor');
        
        return redirect('/dashboard/general'); // Foreman
    }
    return redirect()->route('login');
});

// --- VERIFIKASI QR DOKUMEN ---
Route::get('/verify/timesheet/{timesheet_no}', function($timesheet_no) {
    $timesheet = \App\Models\Timesheet::where('timesheet_no', $timesheet_no)->firstOrFail();
    return view('verify.document', compact('timesheet'));
});
Route::get('/verify/{qr_token}', [VerifyController::class, 'show'])->name('verify.document');
Route::get('/validate-recap/{token}', [VerifyController::class, 'validateRecap'])->name('validate.recap');


// --- 2. TAMU (BELUM LOGIN) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
});


// --- 3. AREA MEMBER (SUDAH LOGIN) ---
Route::middleware('auth')->group(function () {
    
    // Logout & Print Laporan Umum
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/report/print', [ReportController::class, 'print'])->name('report.print');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::middleware(CheckRole::class.':foreman,spv,manager')->get('/sop', function () {
        return view('sop');
    })->name('sop.index');
  Route::get('/timesheet/{id}', [TimesheetController::class, 'show'])->name('timesheet.show')->where('id', '[0-9]+');

    // ==========================================
    // 🔐 MODULE: MANAGER
    // ==========================================
    Route::middleware(CheckRole::class.':manager')->group(function () {
        Route::get('/dashboard/manager', [ManagerDashboardController::class, 'index'])->name('dashboard.manager');
        Route::get('/manager/team', [ManagerDashboardController::class, 'team'])->name('manager.team');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('manager.analytics');
        Route::get('/analytics/export/{type}', [AnalyticsController::class, 'export'])->name('manager.analytics.export');

        // Endpoint API
        Route::get('/manager/api/analytics-stats', [AnalyticsController::class, 'getStats'])->name('api.analytics.stats');
    });
  // ==========================================
// 🔐 MODULE: DEVELOPER (SUPER ADMIN)
// ==========================================
Route::middleware(CheckRole::class.':developer')->prefix('developer')->name('developer.')->group(function () {
    
    // Manajemen Akun (User)
    Route::get('/users', [DeveloperUserController::class, 'index'])->name('users.index');
    Route::post('/users', [DeveloperUserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [DeveloperUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [DeveloperUserController::class, 'destroy'])->name('users.destroy');

});

Route::middleware(CheckRole::class.':spv')->prefix('developer')->name('developer.')->group(function () {
    // Manajemen Vendor
    Route::get('/vendors', [DeveloperVendorController::class, 'index'])->name('vendors.index');
    Route::post('/vendors', [DeveloperVendorController::class, 'store'])->name('vendors.store');
    Route::put('/vendors/{vendor}', [DeveloperVendorController::class, 'update'])->name('vendors.update');
    Route::delete('/vendors/{vendor}', [DeveloperVendorController::class, 'destroy'])->name('vendors.destroy');
});

    // ==========================================
    // 🔐 MODULE: SUPERVISOR (SPV)
    // ==========================================
    Route::middleware(CheckRole::class.':spv')->group(function () {
        Route::get('/dashboard/spv', [SpvDashboardController::class, 'index'])->name('dashboard.spv');
        Route::get('/spv/team', [SpvDashboardController::class, 'team'])->name('spv.team');
        Route::get('/spv/foreman-activity', [ManagerDashboardController::class, 'foremanActivity'])->name('spv.foreman_activity');
    });


    // ==========================================
    // 🔐 MODULE: VENDOR
    // ==========================================
    Route::middleware(CheckRole::class.':vendor,manager,spv,foreman')->group(function () {
        Route::get('master/operators/{id}/document/{type}', [OperatorController::class, 'showDocument'])->name('operators.document');
    });

    Route::middleware(CheckRole::class.':vendor,manager')->group(function () {
        Route::get('/dashboard/vendor', [VendorDashboardController::class, 'index'])->name('dashboard.vendor');
    });

    Route::middleware(CheckRole::class.':vendor,manager,spv')->group(function () {
        Route::get('master/operators', [OperatorController::class, 'index'])->name('operators.index');
        Route::post('master/operators', [OperatorController::class, 'store'])->name('operators.store');
        Route::put('master/operators/{id}', [OperatorController::class, 'update'])->name('operators.update');
        Route::delete('master/operators/{id}', [OperatorController::class, 'destroy'])->name('operators.destroy');
    });

    Route::middleware(CheckRole::class.':vendor,manager')->group(function () {
        // Rute Alat Berat Vendor
        Route::get('/vendor/my-equipments', [VendorEquipmentController::class, 'index'])->name('vendor.my_equipments.index');
        // Rute Storing Vendor
        Route::get('/vendor/storing', [VendorStoringController::class, 'index'])->name('vendor.storing.index');
    });


    // ==========================================
    // 🔐 MODULE: FOREMAN (GENERAL & TRANSAKSI)
    // ==========================================
    Route::middleware(CheckRole::class.':foreman')->group(function () {
        Route::get('/dashboard/general', [ForemanDashboardController::class, 'index'])->name('dashboard.foreman');
        Route::get('/foreman/rekan', [ForemanDashboardController::class, 'rekanForeman'])->name('foreman.rekan');
        
        Route::get('/timesheet/create', [TimesheetController::class, 'create'])->name('timesheet.create');
        Route::post('/timesheet/store', [TimesheetController::class, 'store'])->name('timesheet.store');
        Route::get('/timesheet/{id}/edit', [TimesheetController::class, 'edit'])->name('timesheet.edit');
        Route::post('/timesheet/{id}/update', [TimesheetController::class, 'update'])->name('timesheet.update');
        Route::delete('/timesheet/{timesheet}', [TimesheetController::class, 'destroy'])->name('timesheet.destroy');
        
        // Jembatan API buat Tarik Data Alat & Supir
        Route::get('/api/equipment/{id}/details', [TimesheetController::class, 'getEquipmentDetails'])->name('api.equipment.details');
    });


    // ==========================================
    // 🔐 MODULE: MASTER DATA (UNIT KENDARAAN)
    // ==========================================
    Route::middleware(CheckRole::class.':spv,manager,foreman')->group(function () {
        Route::get('master/units', [HeavyEquipmentController::class, 'index'])->name('units.index');
        Route::get('master/operators-spv', [App\Http\Controllers\Master\OperatorController::class, 'indexSpv'])->name('spv.operators.index');
    });

    Route::middleware(CheckRole::class.':spv')->group(function () {
        Route::post('master/units/batch', [HeavyEquipmentController::class, 'storeBatch'])->name('units.store_batch');
        Route::put('master/units/{id}', [HeavyEquipmentController::class, 'update'])->name('units.update');
        Route::delete('master/units/{id}', [HeavyEquipmentController::class, 'destroy'])->name('units.destroy');
    });


    // ==========================================
    // 🔐 MODULE: APPROVAL
    // ==========================================
    Route::middleware(CheckRole::class.':spv,manager')->group(function () {
        Route::get('/approval/{id}', [ApprovalController::class, 'show'])->name('approval.show');
        Route::get('/approval/json/{id}', [ApprovalController::class, 'getDetails'])->name('approval.json');
        Route::post('/approval/{id}', [ApprovalController::class, 'process'])->name('approval.process');
    });


    // ==========================================
    // NOTIFIKASI & GLOBAL FITUR
    // ==========================================
    Route::post('/notifications/read-all', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user) $user->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.readAll');

    Route::get('/notifications/all', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if (!$user) {
            return response()->json(['notifications' => []], 401);
        }
        
        $notifications = $user->notifications()->get();
        
        return response()->json(['notifications' => $notifications]);
    })->name('notifications.all');

    Route::get('/api/check-notif', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return response()->json([
            'count' => $user ? $user->unreadNotifications->count() : 0
        ]);
    });


    // ==========================================
    // DEVELOPER SWITCHER (GOD MODE)
    // ==========================================
    Route::post('/dev/switch-process', function (Request $request) {
        $user = Auth::user();
        $is_developer = ($user->role === 'developer');
        $has_ticket = (session('is_super_admin_mode') === true);

        if (!$is_developer && !$has_ticket) {
            abort(403, 'Akses Terbatas: Role Developer Diperlukan.');
        }

        session(['is_super_admin_mode' => true]);
        Auth::loginUsingId($request->user_id);
        
        $role = Auth::user()->role;
        $path = ($role == 'manager') ? '/dashboard/manager' : 
               (($role == 'spv') ? '/dashboard/spv' : 
               (($role == 'vendor') ? '/dashboard/vendor' : '/dashboard/general'));

        return redirect($path);
    });

});

// ==========================================
// MAGIC ROUTE (DEBUG ONLY - UNTUK ISI DATA)
// ==========================================
Route::get('/generate-magic-data', function() {
    try {
        $user = \App\Models\User::first();
        if (!$user) return "<h1>ERROR</h1>Tabel users kosong! Buat user dulu via seeder/register.";
        
        $project = \App\Models\Project::first();
        if (!$project) {
            $project = \App\Models\Project::create([
                'code' => 'PRJ-DEMO', 'name' => 'Proyek Demo App'
            ]);
        }

        $ts = new \App\Models\Timesheet();
        $ts->timesheet_no = 'TS-' . rand(1000, 9999);
        $ts->doc_date = now();
        $ts->foreman_id = $user->id;
        $ts->project_id = $project->id;
        $ts->status = 'pending_spv';
        $ts->save();

        \App\Models\TimesheetDetail::create([
            'timesheet_id' => $ts->id,
            'heavy_equipment_id' => \App\Models\HeavyEquipment::first()->id ?? null,
            'operator_id' => \App\Models\Operator::first()->id ?? null,
            'start_time' => '08:00',
            'end_time' => '17:00',
            'total_hours' => 8,
            'work_type' => 'operation',
            'remarks' => 'Generated by Magic Route'
        ]);

        return "<h1>SUKSES!</h1> Data berhasil dibuat.<br>Status: $ts->status <br><a href='/dashboard/spv'>Ke Dashboard SPV</a>";

    } catch (\Exception $e) {
        return "<h1>GAGAL</h1>" . $e->getMessage();
    }
});

