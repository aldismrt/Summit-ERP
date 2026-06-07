<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Transaction, Product, Customer, Rental, Service, PurchaseOrder};
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $today     = now()->toDateString();
        $thisMonth = now()->startOfMonth();

        // Penjualan hari ini
        $todaySales = Transaction::where('status', 'paid')
            ->whereDate('paid_at', $today)
            ->selectRaw('COUNT(*) as count, COALESCE(SUM(total),0) as revenue')
            ->first();

        // Penjualan bulan ini
        $monthSales = Transaction::where('status', 'paid')
            ->where('paid_at', '>=', $thisMonth)
            ->selectRaw('COUNT(*) as count, COALESCE(SUM(total),0) as revenue')
            ->first();

        // Produk stok rendah
        $lowStockCount = Product::whereRaw('stock <= stock_min')->where('is_active', true)->count();

        // Rental aktif & overdue
        $activeRentals  = Rental::where('status', 'active')->count();
        $overdueRentals = Rental::where('status', 'active')
            ->where('expected_return_date', '<', $today)->count();

        // Servis menunggu
        $pendingServices = Service::whereNotIn('status', ['done','delivered','cancelled'])->count();

        // PO belum diterima
        $pendingPOs = PurchaseOrder::whereIn('status', ['sent','partial'])->count();

        // Grafik 7 hari terakhir
        $last7Days = Transaction::where('status', 'paid')
            ->where('paid_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(paid_at) as date, COUNT(*) as count, COALESCE(SUM(total),0) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top 5 produk terlaris bulan ini
        $topProducts = DB::table('transaction_items')
            ->join('transactions', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->join('products', 'products.id', '=', 'transaction_items.product_id')
            ->where('transactions.status', 'paid')
            ->where('transactions.paid_at', '>=', $thisMonth)
            ->selectRaw('products.id, products.name, SUM(transaction_items.qty) as total_qty, SUM(transaction_items.subtotal) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Customer baru bulan ini
        $newCustomers = Customer::where('created_at', '>=', $thisMonth)->count();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'today_sales'      => $todaySales,
                'month_sales'      => $monthSales,
                'low_stock_count'  => $lowStockCount,
                'active_rentals'   => $activeRentals,
                'overdue_rentals'  => $overdueRentals,
                'pending_services' => $pendingServices,
                'pending_pos'      => $pendingPOs,
                'new_customers'    => $newCustomers,
                'sales_chart'      => $last7Days,
                'top_products'     => $topProducts,
            ],
        ]);
    }
}
