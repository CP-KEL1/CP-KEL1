
<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// AUTH CONTROLLER
// ==========================================

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\NotificationController;

// ==========================================
// OWNER CONTROLLERS
// ==========================================

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\MenuController;
use App\Http\Controllers\Owner\TableController;
use App\Http\Controllers\Owner\StockController;
use App\Http\Controllers\Owner\ReportController;
use App\Http\Controllers\Owner\SettingController;
use App\Http\Controllers\Owner\UserController as OwnerUserController;

// ==========================================
// CUSTOMER CONTROLLERS
// ==========================================

use App\Http\Controllers\Customer\AiRecommendationController;
use App\Http\Controllers\Customer\CatalogController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\MenuDetailController;

// ==========================================
// KASIR CONTROLLERS
// ==========================================

use App\Http\Controllers\Kasir\ClosingController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\OpeningBalanceController;
use App\Http\Controllers\Kasir\SettingController as KasirSettingController;
use App\Http\Controllers\Kasir\TransactionController;
use App\Http\Controllers\Kasir\OrderController;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==========================================
// LOGIN OWNER DAN KASIR
// ==========================================

Route::get('/login', function () {
    return response()
        ->view('auth.login')
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');


// ==========================================
// CUSTOMER TANPA LOGIN
// ==========================================

// Sinkronisasi update harga real-time untuk customer (harus sebelum /customer/{qr_code})
Route::get('/customer/price-updates', [NotificationController::class, 'customerPriceUpdates'])
    ->name('customer.price-updates');

// Simpan nama pelanggan ke sesi agar diketahui kasir saat memesan
Route::post('/customer/{qr_code}/nama', [CartController::class, 'saveCustomerName'])
    ->name('customer.name.save');

// Halaman awal berdasarkan QR meja
Route::get('/customer/{qr_code}', [CustomerController::class, 'home'])
    ->name('customer.home');

// Katalog menu
Route::get('/katalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

// Daftar menu lengkap berdasarkan QR meja (Gambar 5.4)
Route::get('/daftar-menu/{qr_code}', [CatalogController::class, 'menuList'])
    ->name('customer.menu.index');

// Rekomendasi Menu AI "Karo Asisten" (Gambar 5.6, F14)
Route::get('/rekomendasi/{qr_code}', [AiRecommendationController::class, 'index'])
    ->name('customer.ai.index');

Route::post('/rekomendasi/{qr_code}/tanya', [AiRecommendationController::class, 'ask'])
    ->name('customer.ai.ask');

// Detail menu berdasarkan QR meja dan ID menu
Route::get('/menu/{qr_code}/{menu}', [MenuDetailController::class, 'show'])
    ->name('customer.menu.detail');


// ==========================================
// KERANJANG CUSTOMER
// ==========================================

Route::get('/keranjang/{qr_code}', [CartController::class, 'index'])
    ->name('customer.cart.index');

Route::post('/keranjang/{qr_code}/tambah', [CartController::class, 'store'])
    ->name('customer.cart.store');

Route::put('/keranjang/{qr_code}/item/{menu}', [CartController::class, 'update'])
    ->name('customer.cart.update');

Route::delete('/keranjang/{qr_code}/item/{menu}', [CartController::class, 'destroy'])
    ->name('customer.cart.destroy');


// ==========================================
// KONFIRMASI, CHECKOUT & PELACAKAN PESANAN CUSTOMER
// ==========================================

Route::get('/konfirmasi/{qr_code}', [CartController::class, 'confirm'])
    ->name('customer.checkout.confirm');

Route::post('/checkout/{qr_code}', [CartController::class, 'checkout'])
    ->name('customer.checkout');

Route::get('/pesanan/{qr_code}/{order_number}', [CartController::class, 'success'])
    ->name('customer.order.success');

Route::post('/pesanan/{qr_code}/{order_number}/bayar-otomatis', [CartController::class, 'confirmDigitalPayment'])
    ->name('customer.order.confirm-payment');

Route::get('/pesanan/{qr_code}/{order_number}/status', [CartController::class, 'statusJson'])
    ->name('customer.order.status-json');

Route::get('/status-pesanan/{qr_code}', [CartController::class, 'trackOrders'])
    ->name('customer.orders.track');


// ==========================================
// OWNER
// GUARD OWNER
// ==========================================

Route::middleware(['auth:owner', 'role:Owner'])->group(function () {

    // LOGOUT OWNER
    Route::post('/owner/logout', [LoginController::class, 'logoutOwner'])
        ->name('owner.logout');

    // DASHBOARD OWNER
    Route::get('/dashboard/owner', [DashboardController::class, 'index'])
        ->name('dashboard.owner');


    // KELOLA KATEGORI
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->name('categories.update');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');


    // KELOLA MENU DAN HARGA
    Route::get('/owner/menus', [MenuController::class, 'index'])
        ->name('menus.index');

    Route::post('/owner/menus', [MenuController::class, 'store'])
        ->name('menus.store');

    Route::put('/owner/menus/{menu}', [MenuController::class, 'update'])
        ->name('menus.update');

    Route::patch('/owner/menus/{menu}/price', [MenuController::class, 'updatePrice'])
        ->name('menus.update-price');

    Route::delete('/owner/menus/{menu}', [MenuController::class, 'destroy'])
        ->name('menus.destroy');


    // KELOLA QR MEJA
    Route::get('/owner/tables', [TableController::class, 'index'])
        ->name('tables.index');

    Route::post('/owner/tables', [TableController::class, 'store'])
        ->name('tables.store');

    Route::put('/owner/tables/{table}', [TableController::class, 'update'])
        ->name('tables.update');

    Route::post('/owner/tables/{table}/regenerate-qr', [TableController::class, 'regenerateQr'])
        ->name('tables.regenerate-qr');

    Route::delete('/owner/tables/{table}', [TableController::class, 'destroy'])
        ->name('tables.destroy');


    // KELOLA STOK
    Route::get('/owner/stock', [StockController::class, 'index'])
        ->name('stock.index');

    Route::post('/owner/stock/add', [StockController::class, 'addStock'])
        ->name('stock.add');

    Route::put('/owner/stock/{id}', [StockController::class, 'update'])
        ->name('stock.update');

    Route::delete('/owner/stock/{id}', [StockController::class, 'destroy'])
        ->name('stock.destroy');


    // KELOLA PENGGUNA / AKUN OWNER (diakses melalui Pengaturan -> Kelola Akun)
    Route::get('/owner/users', [OwnerUserController::class, 'index'])
        ->name('owner.users.index');

    Route::post('/owner/users', [OwnerUserController::class, 'store'])
        ->name('owner.users.store');

    Route::put('/owner/users/{user}', [OwnerUserController::class, 'update'])
        ->name('owner.users.update');

    Route::delete('/owner/users/{user}', [OwnerUserController::class, 'destroy'])
        ->name('owner.users.destroy');


    // LAPORAN
    Route::get('/owner/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/owner/reports/export/excel', [ReportController::class, 'exportExcel'])
        ->name('reports.export.excel');

    Route::get('/owner/reports/export/pdf', [ReportController::class, 'exportPdf'])
        ->name('reports.export.pdf');


    // PENGATURAN
    Route::get('/owner/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::put('/owner/settings/account', [SettingController::class, 'updateAccount'])
        ->name('settings.account.update');

    Route::put('/owner/settings/notifications', [SettingController::class, 'updateNotifications'])
        ->name('settings.notifications.update');

    // NOTIFIKASI OWNER
    Route::get('/owner/notifikasi', [NotificationController::class, 'ownerIndex'])
        ->name('owner.notifications.index');

    Route::get('/owner/notifikasi/feed', [NotificationController::class, 'ownerFeed'])
        ->name('owner.notifications.feed');

    Route::post('/owner/notifikasi/{notification}/read', [NotificationController::class, 'ownerMarkRead'])
        ->name('owner.notifications.read');

    Route::post('/owner/notifikasi/read-all', [NotificationController::class, 'ownerMarkAllRead'])
        ->name('owner.notifications.read-all');

});


// ==========================================
// KASIR
// GUARD KASIR
// ==========================================

Route::middleware(['auth:kasir', 'role:Kasir'])->group(function () {

    // LOGOUT KASIR
    Route::post('/kasir/logout', [LoginController::class, 'logoutKasir'])
        ->name('kasir.logout');

    // INPUT SALDO AWAL KASIR (wajib sebelum masuk dashboard)
    Route::get('/kasir/saldo-awal', [OpeningBalanceController::class, 'create'])
        ->name('kasir.opening-balance.create');

    Route::post('/kasir/saldo-awal', [OpeningBalanceController::class, 'store'])
        ->name('kasir.opening-balance.store');

    // RINGKASAN CLOSING KASIR (tetap dapat diakses setelah shift ditutup)
    Route::get('/kasir/closing/{shift}/ringkasan', [ClosingController::class, 'summary'])
        ->name('kasir.closing.summary');

    Route::middleware('kasir.opening_balance')->group(function () {

        // CLOSING KASIR
        Route::get('/kasir/closing', [ClosingController::class, 'index'])
            ->name('kasir.closing.index');

        Route::post('/kasir/closing', [ClosingController::class, 'store'])
            ->name('kasir.closing.store');

        // DASHBOARD KASIR
        Route::get('/dashboard/kasir', [KasirDashboardController::class, 'index'])
            ->name('dashboard.kasir');


        // TRANSAKSI
        Route::get('/kasir/transaksi', [TransactionController::class, 'index'])
            ->name('kasir.transactions.index');

        Route::post('/kasir/pesanan/{order}/bayar', [TransactionController::class, 'store'])
            ->name('kasir.transactions.store');

        Route::patch('/kasir/transaksi/{transaction}/status', [TransactionController::class, 'updateStatus'])
            ->name('kasir.transactions.update-status');

        Route::get('/kasir/transaksi/{transaction}/struk', [TransactionController::class, 'receipt'])
            ->name('kasir.transactions.receipt');


        // PESANAN
        Route::get('/kasir/pesanan', [OrderController::class, 'index'])
            ->name('kasir.orders.index');

        Route::patch('/kasir/pesanan/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('kasir.orders.update-status');

        Route::get('/kasir/pesanan/{order}/struk-dapur', [TransactionController::class, 'kitchenReceipt'])
            ->name('kasir.orders.kitchen-receipt');


        // NOTIFIKASI KASIR
        Route::get('/kasir/notifikasi', [NotificationController::class, 'kasirIndex'])
            ->name('kasir.notifications.index');

        Route::get('/kasir/notifikasi/feed', [NotificationController::class, 'kasirFeed'])
            ->name('kasir.notifications.feed');

        Route::get('/kasir/notifikasi/{notification}/buka', [NotificationController::class, 'kasirOpen'])
            ->name('kasir.notifications.open');

        Route::post('/kasir/notifikasi/{notification}/read', [NotificationController::class, 'kasirMarkRead'])
            ->name('kasir.notifications.read');

        Route::post('/kasir/notifikasi/read-all', [NotificationController::class, 'kasirMarkAllRead'])
            ->name('kasir.notifications.read-all');

        // PENGATURAN KASIR
        Route::get('/kasir/pengaturan', [KasirSettingController::class, 'index'])
            ->name('kasir.settings.index');

        Route::put('/kasir/pengaturan/struk', [KasirSettingController::class, 'updateReceipt'])
            ->name('kasir.settings.receipt.update');

        Route::put('/kasir/pengaturan/bluetooth', [KasirSettingController::class, 'updateBluetooth'])
            ->name('kasir.settings.bluetooth.update');

        Route::put('/kasir/pengaturan/notifikasi', [KasirSettingController::class, 'updateNotifications'])
            ->name('kasir.settings.notifications.update');

        Route::put('/kasir/pengaturan/operasional', [KasirSettingController::class, 'updateOperational'])
            ->name('kasir.settings.operational.update');

        Route::put('/kasir/pengaturan/akun', [KasirSettingController::class, 'updateAccount'])
            ->name('kasir.settings.account.update');

    });

});
