<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionsController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MilkDeliveryController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\Admin\SettingController;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('admin')  // if logged in, go to dashboard
        : redirect()->route('login'); // otherwise, go to login
});


Route::get('/admin', [HomeController::class,'index'])->middleware(['auth', 'verified'])->name('admin');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Profile Routes (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Milk Billing Admin Panel Routes
    Route::resource('customers', CustomerController::class);
    Route::resource('deliveries', MilkDeliveryController::class);
    Route::resource('bills', BillController::class);
    Route::resource('payments', PaymentController::class);
    Route::get('ajax/bills-by-customer/{id}', [PaymentController::class, 'getBillsByCustomer'])->name('ajax.bills');

    Route::post('/deliveries/{delivery}/update-status', [MilkDeliveryController::class, 'updateStatus'])->name('admin.deliveries.update-status');
    // Custom Reports Page
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    // Optional: Send WhatsApp bill
    Route::post('/bills/{bill}/send-whatsapp', [BillController::class, 'sendWhatsApp'])->name('bills.send.whatsapp');
    // Optional: View/Print Invoice
    Route::get('/bills/{bill}/invoice', [BillController::class, 'invoice'])->name('bills.invoice');
    Route::get('/reports/delivery-pivot', [ReportsController::class, 'deliveryPivot'])->name('reports.delivery-pivot');

    // Transactions Routes
    Route::resource('/transactions', TransactionsController::class);

    // setting route
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

});
Route::get('deliveries/mark-skipped', [MilkDeliveryController::class, 'updateFromLink'])
->name('admin.deliveries.markSkipped');


require __DIR__.'/auth.php';