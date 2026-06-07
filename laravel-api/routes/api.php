<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    DashboardController,
    ProductController,
    CategoryController,
    CustomerController,
    SupplierController,
    TransactionController,
    PurchaseOrderController,
    RentalController,
    ServiceController,
    PromotionController,
    ReportController,
    UserController,
    HrController,
};

Route::prefix('v1')->group(function () {

    // Health
    Route::get('/health', fn() => response()->json(['status'=>'success','message'=>'Summit ERP API running','version'=>'1.0.0','time'=>now()]));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Products
    Route::get('/products/barcode',   [ProductController::class, 'searchByBarcode']);
    Route::post('/products/{product}/stock', [ProductController::class, 'adjustStock']);
    Route::apiResource('products', ProductController::class);

    // Categories
    Route::apiResource('categories', CategoryController::class);

    // Customers / Member
    Route::get('/customers/{customer}/points', [CustomerController::class, 'pointHistory']);
    Route::apiResource('customers', CustomerController::class);

    // Suppliers
    Route::apiResource('suppliers', SupplierController::class);

    // Transactions (POS)
    Route::get('/transactions/summary',   [TransactionController::class, 'summary']);
    Route::post('/transactions/{transaction}/void', [TransactionController::class, 'voidTransaction']);
    Route::apiResource('transactions', TransactionController::class)->only(['index','store','show']);

    // Purchase Orders
    Route::post('/purchase-orders/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive']);
    Route::apiResource('purchase-orders', PurchaseOrderController::class);

    // Rentals
    Route::post('/rentals/{rental}/return', [RentalController::class, 'returnRental']);
    Route::get('/rentals/overdue',          [RentalController::class, 'overdue']);
    Route::apiResource('rentals', RentalController::class);

    // Services
    Route::apiResource('services', ServiceController::class);

    // Promotions
    Route::post('/promotions/validate', [PromotionController::class, 'validateCode']);
    Route::apiResource('promotions', PromotionController::class);

    // Reports
    Route::prefix('reports')->group(function () {
        Route::get('/sales',     [ReportController::class, 'sales']);
        Route::get('/stock',     [ReportController::class, 'stock']);
        Route::get('/customers', [ReportController::class, 'customers']);
        Route::get('/profit',    [ReportController::class, 'profit']);
    });

    // Users / Karyawan
    Route::apiResource('users', UserController::class);

    // ─── HR Module ───────────────────────────────────────────────
    Route::prefix('hr')->group(function () {
        // Attendance
        Route::get('attendance',              [HrController::class, 'attendanceIndex']);
        Route::post('attendance/check-in',    [HrController::class, 'checkIn']);
        Route::post('attendance/check-out',   [HrController::class, 'checkOut']);
        Route::get('attendance/summary',      [HrController::class, 'attendanceSummary']);
        Route::post('attendance/kiosk',       [HrController::class, 'kiosk']);

        // Leave
        Route::get('leaves',                  [HrController::class, 'leaveIndex']);
        Route::post('leaves',                 [HrController::class, 'leaveStore']);
        Route::post('leaves/{leave}/approve', [HrController::class, 'leaveApprove']);

        // Payroll
        Route::get('payroll',                        [HrController::class, 'payrollIndex']);
        Route::post('payroll/generate',              [HrController::class, 'payrollGenerate']);
        Route::get('payroll/{payroll}',              [HrController::class, 'payrollShow']);
        Route::post('payroll/{payroll}/approve',     [HrController::class, 'payrollApprove']);
        Route::post('payroll/{payroll}/mark-paid',   [HrController::class, 'payrollMarkPaid']);

        // Shifts
        Route::get('shifts',  [HrController::class, 'shiftsIndex']);
        Route::post('shifts', [HrController::class, 'shiftsStore']);

        // Salary Setup
        Route::get('salaries',  [HrController::class, 'salaryIndex']);
        Route::post('salaries', [HrController::class, 'salaryStore']);
    });
});
