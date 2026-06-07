<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{Transaction,Product,Customer,TransactionItem};
use Illuminate\Http\{Request,JsonResponse};
use Illuminate\Support\Facades\DB;

class ReportController extends Controller {
    public function sales(Request $request): JsonResponse {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to',   now()->toDateString());
        $groupBy = $request->get('group_by','day');
        $format  = match($groupBy) { 'month'=>'%Y-%m','week'=>'%Y-W%u',default=>'%Y-%m-%d' };
        $data = Transaction::where('status','paid')->whereBetween(DB::raw('DATE(paid_at)'),[$from,$to])
            ->selectRaw("DATE_FORMAT(paid_at,'{$format}') as period, COUNT(*) as count, SUM(total) as revenue, SUM(discount_amount) as discount")
            ->groupBy('period')->orderBy('period')->get();
        $summary = Transaction::where('status','paid')->whereBetween(DB::raw('DATE(paid_at)'),[$from,$to])
            ->selectRaw('COUNT(*) as total_trx, COALESCE(SUM(total),0) as total_revenue, COALESCE(AVG(total),0) as avg_order')->first();
        return response()->json(['status'=>'success','data'=>['chart'=>$data,'summary'=>$summary]]);
    }
    public function stock(Request $request): JsonResponse {
        $lowStock = Product::where('is_active',true)->whereRaw('stock<=stock_min')->with('category:id,name')->get(['id','name','code','stock','stock_min','sell_price','category_id']);
        $overview = Product::where('is_active',true)->selectRaw('COUNT(*) as total_products, SUM(stock*cost_price) as stock_value, SUM(CASE WHEN stock<=stock_min THEN 1 ELSE 0 END) as low_stock_count, SUM(CASE WHEN stock=0 THEN 1 ELSE 0 END) as out_of_stock_count')->first();
        return response()->json(['status'=>'success','data'=>['overview'=>$overview,'low_stock_products'=>$lowStock]]);
    }
    public function customers(Request $request): JsonResponse {
        $byTier = Customer::selectRaw('tier, COUNT(*) as count, SUM(total_spend) as total_spend')->groupBy('tier')->get();
        $topCustomers = Customer::orderByDesc('total_spend')->limit(10)->get(['id','name','member_code','tier','total_spend','points']);
        return response()->json(['status'=>'success','data'=>['by_tier'=>$byTier,'top_customers'=>$topCustomers]]);
    }
    public function profit(Request $request): JsonResponse {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to   = $request->get('to',   now()->toDateString());
        $data = TransactionItem::join('transactions','transactions.id','=','transaction_items.transaction_id')
            ->where('transactions.status','paid')->whereBetween(DB::raw('DATE(transactions.paid_at)'),[$from,$to])
            ->selectRaw('SUM(transaction_items.subtotal) as revenue, SUM(transaction_items.cost_price*transaction_items.qty) as cogs, SUM(transaction_items.subtotal - transaction_items.cost_price*transaction_items.qty) as gross_profit')
            ->first();
        return response()->json(['status'=>'success','data'=>$data]);
    }
}
