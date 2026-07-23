<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\IpPoolController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\CrmController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\DealStageController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketComplainTypeController;
use App\Http\Controllers\PopBranchController;
use App\Http\Controllers\PopAreaController;
use App\Http\Controllers\PopSubAreaController;
use App\Http\Controllers\NetworkController;
use App\Http\Controllers\OltController;
use App\Http\Controllers\OnuController;
use App\Http\Controllers\MikrotikRouterController;
use App\Http\Controllers\NasServerController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\SmsTemplateController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductBrandController;
use App\Http\Controllers\ProductUnitController;
use App\Http\Controllers\ProductStoreController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ClientInvoiceController;
use App\Http\Controllers\SupplierInvoiceController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AccountTransactionController;
use App\Http\Controllers\AccountReportController;
use App\Http\Controllers\BandwidthCategoryController;
use App\Http\Controllers\BandwidthItemController;
use App\Http\Controllers\BandwidthUpstreamController;
use App\Http\Controllers\BandwidthPurchaseController;
use App\Http\Controllers\BandwidthSaleCustomerController;
use App\Http\Controllers\BandwidthSaleController;
use App\Http\Controllers\HotspotController;
use App\Http\Controllers\HotspotProfileController;
use App\Http\Controllers\HotspotUserController;
use App\Http\Controllers\HotspotVoucherBatchController;
use App\Http\Controllers\HotspotVoucherController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\EmployeeLeaveController;
use App\Http\Controllers\EmployeeSalaryController;
use App\Http\Controllers\EmployeeAdvanceSalaryController;
use App\Http\Controllers\EmployeeLoanController;
use App\Http\Controllers\EmployeePayrollController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/information', [SettingController::class, 'index'])->name('information');
        Route::put('/information', [SettingController::class, 'update'])->name('information.update');
        Route::get('/password', [SettingController::class, 'password'])->name('password');
        Route::put('/password', [SettingController::class, 'updatePassword'])->name('password.update');
        Route::resource('payment-methods', PaymentMethodController::class)->except(['show']);
    });

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::get('/activity-logs', [UserController::class, 'activityLogs'])->name('activity-logs');
        Route::get('/roles', [RoleController::class, 'index'])->name('roles');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
        Route::get('/{customer}/logs', [CustomerController::class, 'logs'])->name('logs');
        Route::post('/import', [CustomerController::class, 'import'])->name('import');
        Route::post('/import-mikrotik', [CustomerController::class, 'importMikrotik'])->name('import-mikrotik');
        Route::get('/operation', [CustomerController::class, 'operation'])->name('operation');
        Route::post('/operation', [CustomerController::class, 'processOperation'])->name('operation.process');
        Route::get('/backup-restore', [CustomerController::class, 'backupRestore'])->name('backup-restore');
        Route::post('/backup-restore', [CustomerController::class, 'processBackupRestore'])->name('backup-restore.process');
    });

    Route::resource('packages', PackageController::class);
    Route::post('/packages/sync', [PackageController::class, 'sync'])->name('packages.sync');

    Route::resource('ip-pools', IpPoolController::class);

    Route::prefix('billing')->name('billing.')->group(function () {
        Route::get('/generate', [BillingController::class, 'generate'])->name('generate');
        Route::post('/generate', [BillingController::class, 'processGenerate'])->name('generate.process');
        Route::get('/due', [BillingController::class, 'due'])->name('due');
        Route::get('/paid', [BillingController::class, 'paid'])->name('paid');
        Route::get('/history', [BillingController::class, 'history'])->name('history');
        Route::get('/bulk-recharge', [BillingController::class, 'bulkRecharge'])->name('bulk-recharge');
        Route::post('/bulk-recharge', [BillingController::class, 'processBulkRecharge'])->name('bulk-recharge.process');
        Route::get('/credit-recharge', [BillingController::class, 'creditRechargeList'])->name('credit-recharge');
        Route::post('/credit-recharge', [BillingController::class, 'addCreditRecharge'])->name('credit-recharge.store');
        Route::get('/grace-recharge-logs', [BillingController::class, 'graceRechargeLogs'])->name('grace-recharge-logs');
        Route::post('/payment', [BillingController::class, 'collectPayment'])->name('payment.store');
    });

    Route::prefix('crm')->name('crm.')->group(function () {
        Route::get('/', [CrmController::class, 'dashboard'])->name('dashboard');
        Route::resource('leads', LeadController::class);
        Route::get('leads/{lead}/convert', [LeadController::class, 'convert'])->name('leads.convert');
        Route::post('leads/{lead}/convert', [LeadController::class, 'processConvert'])->name('leads.convert.process');
        Route::resource('clients', ClientController::class);
        Route::resource('deals', DealController::class);
        Route::resource('deal-stages', DealStageController::class);
        Route::get('reports', [CrmController::class, 'reports'])->name('reports');
    });

    Route::resource('tickets', TicketController::class);
    Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
    Route::resource('complaint-types', TicketComplainTypeController::class)->except(['show']);

    Route::prefix('network')->name('network.')->group(function () {
        Route::resource('pop-branches', PopBranchController::class);
        Route::get('pop-branches/{pop}/transactions', [PopBranchController::class, 'transactions'])->name('pop-branches.transactions');
        Route::post('pop-branches/{pop}/transactions', [PopBranchController::class, 'storeTransaction'])->name('pop-branches.transactions.store');
        Route::resource('areas', PopAreaController::class);
        Route::resource('sub-areas', PopSubAreaController::class);
        Route::get('/diagram', [NetworkController::class, 'diagram'])->name('diagram');
    });

    Route::prefix('olt')->name('olt.')->group(function () {
        Route::get('/dashboard', [OltController::class, 'dashboard'])->name('dashboard');
    });
    Route::resource('olts', OltController::class);
    Route::resource('onus', OnuController::class);

    Route::prefix('mikrotik')->name('mikrotik.')->group(function () {
        Route::resource('routers', MikrotikRouterController::class);
        Route::post('routers/{router}/sync', [MikrotikRouterController::class, 'sync'])->name('routers.sync');
        Route::get('routers/{router}/logs', [MikrotikRouterController::class, 'logs'])->name('routers.logs');
        Route::resource('nas-servers', NasServerController::class);
    });

    Route::prefix('sms')->name('sms.')->group(function () {
        Route::get('/send', [SmsController::class, 'send'])->name('send');
        Route::post('/send', [SmsController::class, 'sendMessage'])->name('send.message');
        Route::get('/bulk', [SmsController::class, 'bulk'])->name('bulk');
        Route::post('/bulk', [SmsController::class, 'sendBulk'])->name('bulk.send');
        Route::resource('templates', SmsTemplateController::class);
        Route::get('/reports', [SmsController::class, 'reports'])->name('reports');
        Route::get('/configuration', [SmsController::class, 'configuration'])->name('configuration');
        Route::put('/configuration', [SmsController::class, 'updateConfiguration'])->name('configuration.update');
    });

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('categories', ProductCategoryController::class)->except(['show']);
        Route::resource('brands', ProductBrandController::class)->except(['show']);
        Route::resource('units', ProductUnitController::class)->except(['show']);
        Route::resource('stores', ProductStoreController::class)->except(['show']);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('clients-inv', ClientInvoiceController::class)->names('clients-inv');
        Route::get('client-invoices', [ClientInvoiceController::class, 'invoices'])->name('client-invoices');
        Route::resource('supplier-invoices', SupplierInvoiceController::class);
    });

    Route::prefix('accounts')->name('accounts.')->group(function () {
        Route::resource('chart', AccountController::class);
        Route::resource('transactions', AccountTransactionController::class);
        Route::get('/ledger', [AccountReportController::class, 'ledger'])->name('ledger');
        Route::get('/trial-balance', [AccountReportController::class, 'trialBalance'])->name('trial-balance');
        Route::get('/profit-loss', [AccountReportController::class, 'profitLoss'])->name('profit-loss');
        Route::get('/balance-sheet', [AccountReportController::class, 'balanceSheet'])->name('balance-sheet');
    });

    Route::prefix('bandwidth')->name('bandwidth.')->group(function () {
        Route::resource('categories', BandwidthCategoryController::class)->except(['show']);
        Route::resource('items', BandwidthItemController::class);
        Route::resource('upstreams', BandwidthUpstreamController::class);
        Route::resource('purchases', BandwidthPurchaseController::class);
        Route::resource('sale-customers', BandwidthSaleCustomerController::class);
        Route::resource('sales', BandwidthSaleController::class);
    });

    Route::prefix('hotspot')->name('hotspot.')->group(function () {
        Route::get('/dashboard', [HotspotController::class, 'dashboard'])->name('dashboard');
        Route::resource('profiles', HotspotProfileController::class);
        Route::resource('users', HotspotUserController::class);
        Route::post('users/bulk', [HotspotUserController::class, 'bulkStore'])->name('users.bulk');
        Route::post('users/import', [HotspotUserController::class, 'import'])->name('users.import');
        Route::get('/sessions', [HotspotController::class, 'sessions'])->name('sessions');
        Route::resource('batches', HotspotVoucherBatchController::class);
        Route::get('/vouchers', [HotspotVoucherController::class, 'index'])->name('vouchers');
        Route::get('/vouchers/sold', [HotspotVoucherController::class, 'sold'])->name('vouchers.sold');
    });

    Route::prefix('hr')->name('hr.')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::resource('designations', DesignationController::class)->except(['show']);
        Route::resource('shifts', ShiftController::class)->except(['show']);
        Route::resource('attendances', EmployeeAttendanceController::class);
        Route::get('/attendance-report', [EmployeeAttendanceController::class, 'report'])->name('attendance-report');
        Route::resource('leaves', EmployeeLeaveController::class);
        Route::post('leaves/{leave}/approve', [EmployeeLeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('leaves/{leave}/reject', [EmployeeLeaveController::class, 'reject'])->name('leaves.reject');
        Route::resource('salaries', EmployeeSalaryController::class);
        Route::resource('advance-salaries', EmployeeAdvanceSalaryController::class);
        Route::get('/advance-salary-report', [EmployeeAdvanceSalaryController::class, 'report'])->name('advance-salary-report');
        Route::resource('loans', EmployeeLoanController::class);
        Route::resource('payrolls', EmployeePayrollController::class);
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
        Route::get('/customer', [ReportController::class, 'customer'])->name('customer');
        Route::get('/billing', [ReportController::class, 'billing'])->name('billing');
        Route::get('/network', [ReportController::class, 'network'])->name('network');
        Route::get('/export/{type}', [ReportController::class, 'export'])->name('export');
    });

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});
