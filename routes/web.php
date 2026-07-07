<?php

use App\Http\Controllers\InvitationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\UsherAuthController;
use App\Http\Controllers\TikusAuthController;
use App\Http\Controllers\TikusController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DitaTransaksiController;
use App\Http\Controllers\KotakAmalController;
use App\Http\Controllers\DindaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

// ========================
// DINDA PROJECT - Sensor Dashboard
// ========================
Route::prefix('proyek/dinda')->name('dinda.')->group(function () {
    Route::get('/', [DindaController::class, 'index'])->name('index');
    Route::get('/{device_id}', [DindaController::class, 'show'])->name('show');
});

// Fallback route untuk redirect ke admin login jika ada yang mencari route 'login'
Route::get('/login', function() {
    return redirect()->route('admin.login');
})->name('login');


// Public Invitation Routes
Route::get('/{template}/{client}/to{tamu}', [InvitationController::class, 'show'])
    ->where('tamu', '.*')
    ->name('invitation.show');

Route::post('/{template}/{client}/to{tamu}/confirm', [InvitationController::class, 'confirm'])
    ->where('tamu', '.*')
    ->name('invitation.confirm');

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes with custom middleware
    Route::middleware(\App\Http\Middleware\AdminRedirect::class)->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Client Management
        Route::prefix('clients')->name('clients.')->group(function () {
            Route::get('/', [AdminController::class, 'clients'])->name('index');
            Route::get('/create', [AdminController::class, 'createClient'])->name('create');
            Route::post('/', [AdminController::class, 'storeClient'])->name('store');
            Route::get('/{client}/edit', [AdminController::class, 'editClient'])->name('edit');
            Route::put('/{client}', [AdminController::class, 'updateClient'])->name('update');
            Route::delete('/{client}', [AdminController::class, 'deleteClient'])->name('destroy');
            Route::post('/{client}/upload-asset', [AdminController::class, 'uploadAsset'])->name('upload-asset');
            Route::delete('/{client}/delete-gallery-image', [AdminController::class, 'deleteGalleryImage'])->name('delete-gallery-image');
        });

        // Guest Management
        Route::prefix('guests')->name('guests.')->group(function () {
            Route::get('/', [AdminController::class, 'guests'])->name('index');
            Route::get('/client/{client}', [AdminController::class, 'guests'])->name('by-client');
            Route::get('/export', [AdminController::class, 'exportGuests'])->name('export');
            Route::get('/export/client/{client}', [AdminController::class, 'exportGuests'])->name('export-by-client');
            Route::delete('/{guest}', [AdminController::class, 'destroyGuest'])->name('destroy');
        });

        // Usher Management
        Route::prefix('ushers')->name('ushers.')->group(function () {
            Route::get('/', [\App\Http\Controllers\UsherController::class, 'index'])->name('index');
            Route::get('/create/{clientId}', [\App\Http\Controllers\UsherController::class, 'create'])->name('create');
            Route::post('/store/{clientId}', [\App\Http\Controllers\UsherController::class, 'store'])->name('store');
            Route::get('/{usher}/edit', [\App\Http\Controllers\UsherController::class, 'edit'])->name('edit');
            Route::put('/{usher}', [\App\Http\Controllers\UsherController::class, 'update'])->name('update');
            Route::delete('/{usher}', [\App\Http\Controllers\UsherController::class, 'destroy'])->name('destroy');
        });

        // Di dalam admin middleware group, tambahkan:
        Route::get('/check-permission', function (Request $request) {
            $path = $request->query('path');
            $fullPath = public_path($path);

            return response()->json([
                'path' => $path,
                'full_path' => $fullPath,
                'exists' => file_exists($fullPath),
                'writable' => is_writable($fullPath),
                'is_dir' => is_dir($fullPath)
            ]);
        })->name('admin.check-permission');
            });

        // Di dalam admin group
        Route::get('/logs', function() {
            $logFile = storage_path('logs/laravel.log');
            $logs = file_exists($logFile) ? file_get_contents($logFile) : 'No log file';

            return response($logs)
                ->header('Content-Type', 'text/plain');
        })->name('admin.logs');
});

// Usher/Scanner Authentication Routes
Route::prefix('scanner')->name('scanner.')->group(function () {
    Route::get('/login', [UsherAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UsherAuthController::class, 'login']);
    Route::post('/logout', [UsherAuthController::class, 'logout'])->name('logout');

    // Protected Scanner Routes with custom middleware
    Route::middleware(\App\Http\Middleware\UsherRedirect::class)->group(function () {
        Route::get('/dashboard', function() {
            return view('scanner.dashboard');
        })->name('dashboard');

        // Presensi/Scanning Routes
        Route::prefix('presensi')->name('presensi.')->group(function () {
            Route::get('/', function() {
                return view('scanner.presensi');
            })->name('index');
            Route::post('/scan', [\App\Http\Controllers\ScannerController::class, 'scan'])->name('scan');
            Route::get('/report', [\App\Http\Controllers\ScannerController::class, 'showReport'])->name('report');
            Route::get('/export', [\App\Http\Controllers\ScannerController::class, 'exportPresensi'])->name('export');
        });
    });
});

// Debug route untuk test form
Route::get('/test-confirmation', function() {
    return view('test-confirmation');
});

//ROUTE PROJECT


// ========================
// KOTAK AMAL - ESP32 CAM STREAMING
// ========================
Route::prefix('proyek/kotak_amal')->name('kotak_amal.')->group(function () {
    Route::get('/', [KotakAmalController::class, 'index'])->name('index');
    Route::get('/api/status', [KotakAmalController::class, 'getStatus'])->name('status');
    Route::get('/capture', [KotakAmalController::class, 'capture'])->name('capture');
});

// API route untuk AJAX
Route::get('/api/kotak-amal/status', [KotakAmalController::class, 'getStatus']);

// ========================
// DITA PROJECT
// ========================
// Route untuk halaman produk Dita (halaman yang sudah Anda buat)
Route::get('/dita', function () {
    return view('project.dita.dita'); // sesuaikan dengan path view Anda
})->name('dita.shop');

// Route untuk membuat transaksi baru (dipanggil dari AJAX)
Route::post('/dita/create-transaction', [DitaTransaksiController::class, 'createTransaction'])
    ->name('dita.create-transaction');

// ========================
// TIKUS PROJECT - ESP32 Sensor Monitor
// ========================
Route::prefix('proyek/tikus')->name('tikus.')->group(function () {
    Route::get('/login', [TikusAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [TikusAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [TikusAuthController::class, 'logout'])->name('logout');

    Route::middleware(\App\Http\Middleware\TikusAuthenticate::class)->group(function () {
        Route::get('/', [TikusController::class, 'index'])->name('index');
        Route::get('/data', [TikusController::class, 'getData'])->name('data');

        // Document routes
        Route::post('/document/upload', [TikusController::class, 'uploadDocument'])->name('upload-document');
        Route::get('/document/download/{id}', [TikusController::class, 'downloadDocument'])->name('download-document');
        Route::delete('/document/delete/{id}', [TikusController::class, 'deleteDocument'])->name('delete-document');
        Route::put('/document/status/{id}', [TikusController::class, 'updateDocumentStatus'])->name('update-document-status');

        // Account management routes
        Route::post('/account/store', [TikusController::class, 'storeAccount'])->name('store-account');
        Route::put('/account/{id}', [TikusController::class, 'updateAccount'])->name('update-account');
        Route::delete('/account/{id}', [TikusController::class, 'deleteAccount'])->name('delete-account');
    });
});

// Route untuk webhook Midtrans (tidak perlu CSRF token)
Route::post('/midtrans/notification', [DitaTransaksiController::class, 'handleNotification'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('midtrans.notification');

// Route untuk ESP32 polling (ambil order pending)
Route::get('/esp/pending-order', [DitaTransaksiController::class, 'getPendingOrderForEsp'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('esp.pending-order');

// Route untuk ESP32 konfirmasi order sedang diproses
Route::post('/esp/order-processed', [DitaTransaksiController::class, 'markOrderProcessed'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('esp.order-processed');

// Route untuk ESP32 konfirmasi order selesai
Route::post('/esp/order-completed', [DitaTransaksiController::class, 'markOrderCompleted'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('esp.order-completed');

// Route untuk testing (opsional, nanti bisa dihapus)
Route::get('/test-midtrans-config', function() {
    return [
        'server_key' => config('midtrans.server_key'),
        'client_key' => config('midtrans.client_key'),
        'is_production' => config('midtrans.is_production'),
        'notification_url' => config('midtrans.notification_url')
    ];
});
