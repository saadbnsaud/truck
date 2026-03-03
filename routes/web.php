<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\TruckController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\WarehouseItemController;
use App\Http\Controllers\WarehouseTransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DriverMonthlyExpenseController;
use App\Http\Controllers\PetroAppController;
use App\Http\Controllers\RentalCompanyController;
use App\Http\Controllers\TripExpenseController;
use App\Http\Controllers\AccountMovementController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\FinancialController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// الصفحة الرئيسية
Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

// المسارات التي تتطلب تسجيل دخول (auth)
Route::middleware(['auth'])->group(function () {

    // لوحة التحكم
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // إدارة الصلاحيات والمستخدمين
    Route::resource('roles', 'App\Http\Controllers\RoleController');
    Route::resource('users', UserController::class);

    // الملف الشخصي
    Route::get('profile', [App\Http\Controllers\UserProfileController::class, 'index']);
    Route::post('profile', [App\Http\Controllers\UserProfileController::class, 'updateUserDetails']);

    // الموارد الأساسية
    Route::resource('trucks', TruckController::class);
    Route::resource('drivers', DriverController::class);
    Route::resource('trips', TripController::class);

    // إدارة الأصناف
    Route::get('warehouse-items', [WarehouseItemController::class, 'index'])->name('warehouse-items.index');
    Route::get('warehouse-items/create', [WarehouseItemController::class, 'create'])->name('warehouse-items.create');
    Route::post('warehouse-items/store', [WarehouseItemController::class, 'store'])->name('warehouse-items.store');
    Route::get('warehouse-items/edit/{id}', [WarehouseItemController::class, 'edit'])->name('warehouse-items.edit');
    Route::post('warehouse-items/update/{id}', [WarehouseItemController::class, 'update'])->name('warehouse-items.update');
    Route::get('warehouse-items/delete/{id}', [WarehouseItemController::class, 'destroy'])->name('warehouse-items.delete');

    // الصفحات الخاصة بإنشاء معاملات المخزن (وارد / صادر)
    Route::get('warehouse-transactions/create-in', [WarehouseTransactionController::class, 'createIn'])->name('warehouse-transactions.create-in');
    Route::get('warehouse-transactions/create-out', [WarehouseTransactionController::class, 'createOut'])->name('warehouse-transactions.create-out');
    Route::post('warehouse-transactions/store', [WarehouseTransactionController::class, 'store'])->name('warehouse-transactions.store');
    Route::resource('warehouse-transactions', WarehouseTransactionController::class)->except(['create', 'store']);

    // تقارير
    Route::get('/reports/trucks', [ReportController::class, 'truckReport'])->name('reports.trucks');
    Route::get('/reports/drivers', [App\Http\Controllers\DriverReportController::class, 'index'])->name('reports.drivers');
    Route::get('/reports/trips', [ReportController::class, 'trips'])->name('reports.trips');
    Route::get('/reports/warehouse', [ReportController::class, 'warehouseReport'])->name('reports.warehouse');
    Route::get('/reports', function () {
        return view('reports.menu');
    })->name('reports.menu');

    // مصاريف السائقين
    Route::get('/driver-expenses/summary', [DriverMonthlyExpenseController::class, 'summary'])->name('driver-expenses.summary');
    Route::get('/driver-expenses/yearly-summary', [DriverMonthlyExpenseController::class, 'yearlySummary'])->name('driver-expenses.yearly-summary');
    Route::resource('driver-expenses', DriverMonthlyExpenseController::class);

    // تسوية مصاريف السائقين
    Route::post('/driver-expenses/settle', [DriverMonthlyExpenseController::class, 'settle'])->name('driver-expenses.settle');
    Route::get('/driver-expenses/settle-form', [DriverMonthlyExpenseController::class, 'settleForm'])->name('driver-expenses.settle-form');
    Route::post('/driver-expenses/settle-final', [DriverMonthlyExpenseController::class, 'settleFinal'])->name('driver-expenses.settle-final');
    Route::get('/driver-expenses/final-settlement', [DriverMonthlyExpenseController::class, 'finalSettlement'])->name('driver-expenses.final-settlement');

    // شركات الإيجار
    Route::resource('rental-companies', RentalCompanyController::class);
    Route::get('/companies/trip-counts', [RentalCompanyController::class, 'tripsCount'])->name('companies.trip-counts');

    // إغلاق الرحلات
    Route::patch('/trips/{trip}/close', [TripController::class, 'close'])->name('trips.close');

    // مصاريف الرحلات
    Route::resource('trip-expenses', TripExpenseController::class);
    Route::get('trips/{trip}/expenses/create', [TripExpenseController::class, 'create'])->name('trip-expenses.create');
    Route::get('trips/{trip}/expenses', [TripExpenseController::class, 'index'])->name('trip-expenses.index');
    Route::post('trips/{trip}/expenses', [TripExpenseController::class, 'store'])->name('trip-expenses.store');

    // الحركات المالية
    Route::get('/account-movements', [AccountMovementController::class, 'index'])->name('account_movements.index');
    Route::post('/account-movements', [AccountMovementController::class, 'store'])->name('account_movements.store');
    Route::get('/account-movements/opening', function () {
        return view('account_movements.opening');
    })->name('account_movements.opening');
    Route::post('/account-movements/opening', [AccountMovementController::class, 'storeOpening'])->name('account_movements.opening.store');
    Route::get('/account-movements/create', [AccountMovementController::class, 'create'])->name('account_movements.create');
    Route::get('/account-movements/{id}/edit', [AccountMovementController::class, 'edit'])->name('account_movements.edit');
    Route::put('/account-movements/{id}', [AccountMovementController::class, 'update'])->name('account_movements.update');
    Route::delete('/account-movements/{id}', [AccountMovementController::class, 'destroy'])->name('account_movements.destroy');

    // الرواتب
    Route::get('/salaries', [SalaryController::class, 'index'])->name('salaries.index');
    Route::post('/salaries/generate', [SalaryController::class, 'generate'])->name('salaries.generate');
    Route::post('/salaries/{salary}/pay', [SalaryController::class, 'pay'])->name('salaries.pay');
    Route::post('/salaries/open-month', [SalaryController::class, 'openMonth'])->name('salaries.open-month');

    // التقارير المالية
    Route::get('/financial-report', [FinancialController::class, 'index'])->name('financial.report');

});

// واجهة PetroApp (يمكن تحتاج تحطها داخل auth حسب الحاجة)
Route::get('/petro/vehicles', [PetroAppController::class, 'vehicles']);
Route::post('/petro/trips', [PetroAppController::class, 'createTrip']);
