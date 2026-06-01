<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\InkItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockIssueController;
use App\Http\Controllers\StockSupplyController;
use App\Http\Controllers\StockTransferController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('auth.login'));

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('warehouses', WarehouseController::class)->except('show')->middleware('permission:manage warehouses');
    Route::delete('ink-items/bulk-destroy', [InkItemController::class, 'bulkDestroy'])->name('ink-items.bulk-destroy')->middleware('permission:manage ink items');
    Route::resource('ink-items', InkItemController::class)->except('show')->middleware('permission:manage ink items');
    Route::resource('departments', DepartmentController::class)->except('show')->middleware('permission:manage departments');
    Route::get('stock/ink-catalog', [StockController::class, 'inkCatalog'])->name('stock.ink-catalog')->middleware('permission:view reports');
    Route::get('stock/ink-catalog/pdf', [StockController::class, 'inkCatalogPdf'])->name('stock.ink-catalog.pdf')->middleware('permission:view reports');
    Route::get('stock/warehouse-stock/pdf', [StockController::class, 'warehouseStockPdf'])->name('stock.warehouse-stock.pdf')->middleware('permission:view reports');
    Route::get('stock-alerts', [StockController::class, 'lowAlerts'])->name('stock-alerts.index')->middleware('permission:view reports');
    Route::resource('stock', StockController::class)->except('show')->middleware('permission:view reports');
    Route::resource('users', UserController::class)->except('show')->middleware('permission:manage users');
    Route::resource('roles', RoleController::class)->except('show')->middleware('permission:manage roles');
    Route::resource('supplies', StockSupplyController::class)->except('show')->middleware('permission:stock supply');
    Route::get('issues/quantity', [StockIssueController::class, 'quantity'])->name('issues.quantity')->middleware('permission:stock issue');
    Route::resource('issues', StockIssueController::class)->except('show')->middleware('permission:stock issue');
    Route::get('transfers/quantity', [StockTransferController::class, 'quantity'])->name('transfers.quantity')->middleware('permission:stock supply');
    Route::resource('transfers', StockTransferController::class)->except('show')->middleware('permission:stock supply');

    Route::prefix('reports')->name('reports.')->middleware('permission:view reports')->group(function () {
        Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
        Route::get('/consumption', [ReportController::class, 'consumption'])->name('consumption');
        Route::get('/ink-movement', [ReportController::class, 'inkMovement'])->name('ink-movement');
        Route::get('/ink-movement/supplies/pdf', [ReportController::class, 'inkMovementSuppliesPdf'])->name('ink-movement.supplies-pdf');
        Route::get('/ink-movement/issues/pdf', [ReportController::class, 'inkMovementIssuesPdf'])->name('ink-movement.issues-pdf');
        Route::get('/department-consumption', [ReportController::class, 'departmentConsumption'])->name('department-consumption');
        Route::get('/department-issues', [ReportController::class, 'departmentIssues'])->name('department-issues');
    });

    Route::get('/audit-logs', AuditLogController::class)->name('audit.index')->middleware('permission:view audit logs');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
