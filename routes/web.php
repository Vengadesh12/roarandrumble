<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Attendance\Admin\DashboardController as AttendanceAdminDashboardController;
use App\Http\Controllers\Attendance\Admin\EmployeeController as AttendanceEmployeeController;
use App\Http\Controllers\Attendance\Admin\LeaveApprovalController;
use App\Http\Controllers\Attendance\Admin\ReportController as AttendanceReportController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Attendance\LeaveController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PantryController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
// use App\Http\Controllers\RulesController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\StaffAuthController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\StaffManagementController;
use App\Http\Middleware\StaffAuthenticated;
use App\Http\Middleware\StaffGuest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard.index')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware(StaffGuest::class)->group(function () {
    Route::get('/staff/login', [StaffAuthController::class, 'showLoginForm'])->name('staff.login');
    Route::post('/staff/login', [StaffAuthController::class, 'login'])->name('staff.login.attempt');
});

Route::prefix('staff')->name('staff.')->middleware(StaffAuthenticated::class)->group(function () {
    Route::post('/logout', [StaffAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    Route::get('customers', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('/customer/create', [CustomerController::class, 'create'])->name('customer.create');
    Route::post('/customer/store', [CustomerController::class, 'store'])->name('customer.store');
    Route::get('/customer/lookup', [CustomerController::class, 'lookup'])->name('customer.lookup');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing', [BillingController::class, 'store'])->name('billing.store');

    Route::get('/sessions', [SessionController::class, 'index'])->name('session.index');
    Route::get('/session/create', [SessionController::class, 'create'])->name('session.create');
    Route::post('/session/store', [SessionController::class, 'store'])->name('session.store');
    Route::post('/session/{id}/start', [SessionController::class, 'Start'])->name('session.start');
    Route::post('staff/session/end/{id}', [SessionController::class, 'end'])->name('session.end');

    Route::get('/qr-scanner', [SessionController::class, 'staffScanner'])->name('customer.scanner');
    Route::post('/scan-customer-qr', [SessionController::class, 'scanQr'])->name('customer.scan.qr');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::put('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('/admin/profile/admins', [AdminController::class, 'storeAdmin'])->name('admin.store');

    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard.index');
    });

    Route::controller(StaffManagementController::class)->group(function () {
        Route::get('staff-management', 'index')->name('staff.index');
        Route::get('staff-management/create', 'create')->name('staff.create');
        Route::post('staff-management', 'store')->name('staff.store');
        Route::get('staff-management/{staff}/edit', 'edit')->name('staff.edit');
        Route::put('staff-management/{staff}', 'update')->name('staff.update');
        Route::delete('staff-management/{staff}', 'destroy')->name('staff.destroy');

        Route::get('staff-login-logs', 'StaffLogindex')->name('logs.staff');
    });

    Route::controller(InvoiceController::class)->group(function () {
        Route::get('invoices', 'index')->name('invoice.index');
        Route::get('invoice/create', 'create')->name('invoice.create');
        Route::post('invoice/store', 'store')->name('invoice.store');
        Route::get('invoice/{id}/edit', 'edit')->name('invoice.edit');
        Route::get('invoice/{id}', 'show')->name('invoice.show');
        Route::put('invoice/{id}', 'update')->name('invoice.update');
        Route::delete('invoice/{id}', 'destroy')->name('invoice.destroy');
        Route::get('/invoice/{id}/download', 'download')->name('invoice.download');
    });

    Route::controller(CustomerController::class)->group(function () {
        Route::get('customers', 'index')->name('customer.index');
        Route::get('customer/create', 'create')->name('customer.create');
        Route::post('customer/store', 'store')->name('customer.store');
        Route::get('customer/lookup', 'lookup')->name('customer.lookup');
        Route::get('customer/find/{mobile}', 'find')->name('customer.find');
        Route::put('customer/{id}', 'update')->name('customer.update');
        Route::delete('customer/{id}', 'destroy')->name('customer.destroy');

        Route::get('/loyalty', 'loyalty')->name('loyalty.index');
        Route::post('/loyalty/redeem/{id}', 'redeem')->name('loyalty.redeem');

        Route::get('/qr-scanner', 'scanner')->name('scanner.customer');
        Route::post('/scan-customer-qr', 'scanQr')->name('scan.qr.customer');
    });

    Route::controller(PaymentController::class)->group(function () {
        Route::get('payments', 'index')->name('payment.index');
        Route::get('payment/create', 'create')->name('payment.create');
        Route::post('payment/store', 'store')->name('payment.store');
        Route::get('payment/{id}/edit', 'edit')->name('payment.edit');
        Route::put('payment/{id}', 'update')->name('payment.update');
        Route::get('payment/{id}', 'destroy')->name('payment.destroy');
    });

    // Route::controller(PortController::class)->group(function () {
    //     Route::get('ports', 'index')->name('port.index');
    //     Route::get('port/create', 'create')->name('port.create');
    //     Route::post('port/store', 'store')->name('port.store');
    //     Route::get('port/{id}/edit', 'edit')->name('port.edit');
    //     Route::put('port/{id}', 'update')->name('port.update');
    //     Route::get('port/{id}', 'destroy')->name('port.destroy');
    // });

    // Route::controller(ChargeController::class)->group(function () {
    //     Route::get('charges', 'index')->name('charge.index');
    //     Route::get('charge/create', 'create')->name('charge.create');
    //     Route::post('charge/store', 'store')->name('charge.store');
    //     Route::get('charge/{id}/edit', 'edit')->name('charge.edit');
    //     Route::put('charge/{id}', 'update')->name('charge.update');
    //     Route::get('charge/{id}', 'destroy')->name('charge.destroy');
    // });

    // Route::controller(TaxController::class)->group(function () {
    //     Route::get('taxes', 'index')->name('tax.index');
    //     Route::get('tax/create', 'create')->name('tax.create');
    //     Route::post('tax/store', 'store')->name('tax.store');
    //     Route::get('tax/{id}/edit', 'edit')->name('tax.edit');
    //     Route::put('tax/{id}', 'update')->name('tax.update');
    //     Route::get('tax/{id}', 'destroy')->name('tax.destroy');
    // });

    // Route::controller(ShipmentController::class)->group(function () {
    //     Route::get('shipments', 'index')->name('shipment.index');
    //     Route::get('shipment/create', 'create')->name('shipment.create');
    //     Route::post('shipment/store', 'store')->name('shipment.store');
    //     Route::get('shipment/{id}/edit', 'edit')->name('shipment.edit');
    //     Route::get('shipment/{id}', 'show')->name('shipment.show');
    //     Route::put('shipment/{id}', 'update')->name('shipment.update');
    //     Route::delete('shipment/{id}', 'destroy')->name('shipment.destroy');
    // });

    // Route::controller(VendorController::class)->group(function () {
    //     Route::get('vendors', 'index')->name('vendor.index');
    //     Route::get('vendor/create', 'create')->name('vendor.create');
    //     Route::post('vendor/store', 'store')->name('vendor.store');
    //     Route::get('vendor/{id}/edit', 'edit')->name('vendor.edit');
    //     Route::get('vendor/{id}', 'show')->name('vendor.show');
    //     Route::put('vendor/{id}', 'update')->name('vendor.update');
    //     Route::delete('vendor/{id}', 'destroy')->name('vendor.destroy');
    // });

    Route::controller(ExpenseController::class)->group(function () {
        Route::get('expenses', 'index')->name('expense.index');
        Route::get('expense/create', 'create')->name('expense.create');
        Route::post('expense/store', 'store')->name('expense.store');
        Route::get('expense/{id}/edit', 'edit')->name('expense.edit');
        Route::get('expense/{id}', 'show')->name('expense.show');
        Route::put('expense/{id}', 'update')->name('expense.update');
        Route::delete('expense/{id}', 'destroy')->name('expense.destroy');
    });

    // Route::controller(ContainerController::class)->group(function () {
    //     Route::get('containers', 'index')->name('container.index');
    //     Route::get('container/create', 'create')->name('container.create');
    //     Route::post('container/store', 'store')->name('container.store');
    //     Route::get('container/{id}/edit', 'edit')->name('container.edit');
    //     Route::get('container/{id}', 'show')->name('container.show');
    //     Route::put('container/{id}', 'update')->name('container.update');
    //     Route::delete('container/{id}', 'destroy')->name('container.destroy');
    // });

    // Route::controller(CargoDetailController::class)->group(function () {
    //     Route::get('cargo-details', 'index')->name('cargo-detail.index');
    //     Route::get('cargo-detail/create', 'create')->name('cargo-detail.create');
    //     Route::post('cargo-detail/store', 'store')->name('cargo-detail.store');
    //     Route::get('cargo-detail/{id}/edit', 'edit')->name('cargo-detail.edit');
    //     Route::get('cargo-detail/{id}', 'show')->name('cargo-detail.show');
    //     Route::put('cargo-detail/{id}', 'update')->name('cargo-detail.update');
    //     Route::delete('cargo-detail/{id}', 'destroy')->name('cargo-detail.destroy');
    // });

    // Route::controller(CreditNoteController::class)->group(function () {
    //     Route::get('credit-notes', 'index')->name('credit-note.index');
    //     Route::get('credit-note/create', 'create')->name('credit-note.create');
    //     Route::post('credit-note/store', 'store')->name('credit-note.store');
    //     Route::get('credit-note/{id}/edit', 'edit')->name('credit-note.edit');
    //     Route::get('credit-note/{id}', 'show')->name('credit-note.show');
    //     Route::put('credit-note/{id}', 'update')->name('credit-note.update');
    //     Route::delete('credit-note/{id}', 'destroy')->name('credit-note.destroy');
    // });

    // Route::controller(DebitNoteController::class)->group(function () {
    //     Route::get('debit-notes', 'index')->name('debit-note.index');
    //     Route::get('debit-note/create', 'create')->name('debit-note.create');
    //     Route::post('debit-note/store', 'store')->name('debit-note.store');
    //     Route::get('debit-note/{id}/edit', 'edit')->name('debit-note.edit');
    //     Route::get('debit-note/{id}', 'show')->name('debit-note.show');
    //     Route::put('debit-note/{id}', 'update')->name('debit-note.update');
    //     Route::delete('debit-note/{id}', 'destroy')->name('debit-note.destroy');
    // });

    // Route::controller(DesignationController::class)->group(function () {
    //     Route::get('designations', 'index')->name('designation.index');
    //     Route::get('designation/create', 'create')->name('designation.create');
    //     Route::post('designation/store', 'store')->name('designation.store');
    //     Route::get('designation/{id}/edit', 'edit')->name('designation.edit');
    //     Route::put('designation/{id}', 'update')->name('designation.update');
    //     Route::get('designation/{id}', 'destroy')->name('designation.destroy');
    // });

    // Route::controller(EmployeeController::class)->group(function () {
    //     Route::get('employess', 'index')->name('employee.index');
    //     Route::get('employee/create', 'create')->name('employee.create');
    //     Route::post('employee/store', 'store')->name('employee.store');
    //     Route::get('employee/{id}/edit', 'edit')->name('employee.edit');
    //     Route::put('employee/{id}', 'update')->name('employee.update');
    //     Route::get('employee/{id}', 'destroy')->name('employee.destroy');
    // });

    // Route::controller(SupplierController::class)->group(function () {
    //     Route::get('suppliers', 'index')->name('supplier.index');
    //     Route::get('supplier/create', 'create')->name('supplier.create');
    //     Route::post('supplier/store', 'store')->name('supplier.store');
    //     Route::get('supplier/{id}/edit', 'edit')->name('supplier.edit');
    //     Route::put('supplier/{id}', 'update')->name('supplier.update');
    //     Route::get('supplier/{id}', 'destroy')->name('supplier.destroy');
    // });

    // Route::controller(ProductController::class)->group(function () {
    //     Route::get('products', 'index')->name('product.index');
    //     Route::get('product/create', 'create')->name('product.create');
    //     Route::post('product/store', 'store')->name('product.store');

    //     Route::get('product/product-code', 'generateCode');

    //     Route::get('product/{id}/edit', 'edit')->name('product.edit');
    //     Route::put('product/{id}', 'update')->name('product.update');
    //     Route::get('product/{id}', 'destroy')->name('product.destroy');
    // });

    Route::controller(ReportController::class)->group(function () {
        Route::get('reports', 'index')->name('report.index');
        Route::get('reports/customers', 'customerReports')->name('report.customers');
        Route::get('reports/sales', 'salesReports')->name('report.sales');
        Route::get('reports/accounts', 'accountsReports')->name('report.accounts');
        Route::get('reports/age', 'ageReport')->name('agereport');
    });

    Route::controller(PackageController::class)->group(function () {
        Route::get('packages', 'index')->name('package.index');
        Route::get('package/create', 'create')->name('package.create');
        Route::post('package/store', 'store')->name('package.store');
        Route::get('package/{id}/edit', 'edit')->name('package.edit');
        Route::put('package/{id}', 'update')->name('package.update');
        Route::delete('package/{id}', 'destroy')->name('package.destroy');
    });

    Route::controller(SessionController::class)->group(function () {
        Route::get('/sessions', 'index')->name('session.index');
        Route::get('/session/create', 'create')->name('session.create');
        Route::post('/session/store', 'store')->name('session.store');

        Route::post('/session/{id}/start', 'Start')->name('session.start');

        Route::post('/session/{id}/end', 'end')->name('session.end');
        Route::post('/session/{id}/pause', 'pause')->name('session.pause');
        Route::post('/session/{id}/resume', 'resume')->name('session.resume');
        Route::get('/session/{session}/qr-code', 'qrCode')->name('session.qr.image');
        Route::get('/session/qr/{token}', 'scanQr')->name('session.qr.scan');
        Route::get('/time-engine', 'timeEngine')->name('session.engine');
        Route::get('/extra-time', 'extraTime')->name('session.extra');

        Route::get('/session/qr-scanner', 'scanner')->name('session.qr.scanner');
        Route::post('/session/scan-qr', 'scanQr')->name('session.scan.qr');
    });

    Route::controller(BillingController::class)->group(function () {
        Route::get('/billing-payments', 'index')->name('billing.index');
        Route::post('/billing-payments', 'store')->name('billing.store');
    });

    Route::controller(PantryController::class)->group(function () {
        Route::get('/pantry/products', 'Pantryindex')->name('product.index');
        Route::get('/pantry/product/create', 'Pantrycreate')->name('product.create');
        Route::post('/pantry/product/store', 'Pantrystore')->name('product.store');
        Route::get('/pantry/product/{id}/edit', 'Pantryedit')->name('product.edit');
        Route::put('/pantry/product/{id}', 'Pantryupdate')->name('product.update');
        Route::delete('/pantry/product/{id}', 'Pantrydestroy')->name('product.destroy');

        Route::get('orders', 'OrderIndex')->name('order.index');
        Route::get('order/create', 'OrderCreate')->name('order.create');
        Route::post('order/store', 'OrderStore')->name('order.store');
        Route::get('order/{id}', 'OrderShow')->name('order.show');
        Route::get('order/{id}/edit', 'OrderEdit')->name('order.edit');
        Route::put('order/{id}', 'OrderUpdate')->name('order.update');
        Route::delete('order/{id}', 'OrderDestroy')->name('order.destroy');

        Route::post('/pantry/order/{id}/status', 'updateOrderStatus')->name('order.status.update');

        Route::get('/sales/products', 'salesReport')->name('sales.index');
    });
});

/*
|--------------------------------------------------------------------------
| Office Attendance Management System
|--------------------------------------------------------------------------
| Self-contained module (Bootstrap 5 UI) reusing the default `web`/`auth`
| guard. Employee and admin areas are separated by the `role` middleware.
*/
Route::middleware('auth')->prefix('attendance')->name('attendance.')->group(function () {
    // Role-aware entry point.
    Route::get('/', function () {
        return Auth::user()->isAdmin()
            ? redirect()->route('attendance.admin.dashboard')
            : redirect()->route('attendance.dashboard');
    })->name('home');

    // Employee area.
    Route::middleware('role:employee,admin')->group(function () {
        Route::get('/dashboard', [AttendanceController::class, 'index'])->name('dashboard');
        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('check-in');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('check-out');

        Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
        Route::get('/leaves/apply', [LeaveController::class, 'create'])->name('leaves.create');
        Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    });

    // Admin area.
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AttendanceAdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/employees', [AttendanceEmployeeController::class, 'index'])->name('employees');
        Route::get('/reports', [AttendanceReportController::class, 'index'])->name('reports');

        Route::get('/leaves', [LeaveApprovalController::class, 'index'])->name('leaves.index');
        Route::post('/leaves/{leaveRequest}/approve', [LeaveApprovalController::class, 'approve'])->name('leaves.approve');
        Route::post('/leaves/{leaveRequest}/reject', [LeaveApprovalController::class, 'reject'])->name('leaves.reject');
    });
});

// Route::post('/api/rules/send-otp', [RulesController::class, 'sendOtp']);
// Route::post('/api/rules/verify-otp', [RulesController::class, 'verifyOtp']);
