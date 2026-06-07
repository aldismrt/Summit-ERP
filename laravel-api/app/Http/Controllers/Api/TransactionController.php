<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Transaction, TransactionItem, TransactionPayment, Product, Customer, StockMovement, PointTransaction, Promotion};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = Transaction::with(['customer:id,name,member_code','user:id,name','items']);

        if ($request->search) $q->where('invoice_number','like',"%{$request->search}%");
        if ($request->status) $q->where('status', $request->status);
        if ($request->type)   $q->where('type', $request->type);
        if ($request->date_from) $q->whereDate('created_at', '>=', $request->date_from);
        if ($request->date_to)   $q->whereDate('created_at', '<=', $request->date_to);
        if ($request->customer_id) $q->where('customer_id', $request->customer_id);

        $transactions = $q->latest()->paginate($request->get('per_page', 20));
        return response()->json(['status'=>'success','data'=>$transactions->items(),'meta'=>['current_page'=>$transactions->currentPage(),'last_page'=>$transactions->lastPage(),'total'=>$transactions->total()]]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'items'               => 'required|array|min:1',
            'items.*.product_id'  => 'required|exists:products,id',
            'items.*.qty'         => 'required|integer|min:1',
            'items.*.unit_price'  => 'required|numeric|min:0',
            'payments'            => 'required|array|min:1',
            'payments.*.method'   => 'required|in:cash,qris,debit,credit,transfer,point',
            'payments.*.amount'   => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($request) {
            // Hitung subtotal
            $subtotal = collect($request->items)->sum(fn($i) => ($i['unit_price'] * $i['qty']) - ($i['discount'] ?? 0));

            // Apply promo
            $discountAmount = 0;
            if ($request->promo_code) {
                $promo = Promotion::where('code', $request->promo_code)->where('is_active', true)->first();
                if ($promo && $promo->is_valid) {
                    $discountAmount = $promo->type === 'percentage'
                        ? min($subtotal * $promo->value / 100, $promo->max_discount ?? PHP_INT_MAX)
                        : $promo->value;
                    $promo->increment('usage_count');
                }
            }

            // Points used
            $pointsUsed = 0;
            foreach ($request->payments as $p) {
                if ($p['method'] === 'point') $pointsUsed += $p['amount'] / 100; // 100 poin = Rp 1000
            }

            $total       = max(0, $subtotal - $discountAmount);
            $paidAmount  = collect($request->payments)->sum('amount');
            $pointsEarned = (int) ($total / 10000); // 1 poin per Rp 10.000

            $trx = Transaction::create([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad(Transaction::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT),
                'type'           => $request->get('type','sale'),
                'status'         => 'paid',
                'customer_id'    => $request->customer_id,
                'user_id'        => $request->user_id ?? 1,
                'subtotal'       => $subtotal,
                'discount_amount'=> $discountAmount,
                'tax_amount'     => 0,
                'total'          => $total,
                'paid_amount'    => $paidAmount,
                'change_amount'  => max(0, $paidAmount - $total),
                'points_earned'  => $pointsEarned,
                'points_used'    => $pointsUsed,
                'promo_code'     => $request->promo_code,
                'notes'          => $request->notes,
                'paid_at'        => now(),
            ]);

            // Save items + deduct stock
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subItem = ($item['unit_price'] * $item['qty']) - ($item['discount'] ?? 0);
                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id'     => $product->id,
                    'product_name'   => $product->name,
                    'unit_price'     => $item['unit_price'],
                    'cost_price'     => $product->cost_price,
                    'qty'            => $item['qty'],
                    'discount'       => $item['discount'] ?? 0,
                    'subtotal'       => $subItem,
                ]);
                $before = $product->stock;
                $after  = $before - $item['qty'];
                $product->decrement('stock', $item['qty']);
                StockMovement::create(['product_id'=>$product->id,'type'=>'out','qty'=>-$item['qty'],'stock_before'=>$before,'stock_after'=>$after,'reference_type'=>'transaction','reference_id'=>$trx->id,'user_id'=>$request->user_id ?? 1]);
            }

            // Save payments
            foreach ($request->payments as $payment) {
                TransactionPayment::create(['transaction_id'=>$trx->id,'method'=>$payment['method'],'amount'=>$payment['amount'],'reference'=>$payment['reference'] ?? null]);
            }

            // Update customer points & spend
            if ($request->customer_id) {
                $customer = Customer::find($request->customer_id);
                if ($customer) {
                    $customer->increment('points', $pointsEarned - $pointsUsed);
                    $customer->increment('total_spend', $total);
                    PointTransaction::create(['customer_id'=>$customer->id,'type'=>'earn','points'=>$pointsEarned,'balance_after'=>$customer->points,'description'=>"Pembelian {$trx->invoice_number}",'reference_type'=>'transaction','reference_id'=>$trx->id]);
                    // Update tier
                    $tier = match(true) { $customer->total_spend >= 10000000=>'platinum', $customer->total_spend >= 5000000=>'gold', $customer->total_spend >= 1000000=>'silver', default=>'bronze' };
                    $customer->update(['tier'=>$tier]);
                }
            }

            return response()->json(['status'=>'success','message'=>'Transaksi berhasil','data'=>$trx->load(['items','payments','customer:id,name,member_code'])], 201);
        });
    }

    public function show(Transaction $transaction): JsonResponse
    {
        return response()->json(['status'=>'success','data'=>$transaction->load(['items.product','payments','customer','user:id,name'])]);
    }

    public function voidTransaction(Request $request, Transaction $transaction): JsonResponse
    {
        if ($transaction->status !== 'paid') return response()->json(['status'=>'error','message'=>'Hanya transaksi paid yang bisa di-void'], 422);
        DB::transaction(function () use ($transaction) {
            // Return stock
            foreach ($transaction->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $before = $product->stock;
                    $product->increment('stock', $item->qty);
                    StockMovement::create(['product_id'=>$product->id,'type'=>'return','qty'=>$item->qty,'stock_before'=>$before,'stock_after'=>$before+$item->qty,'reference_type'=>'transaction','reference_id'=>$transaction->id,'user_id'=>1]);
                }
            }
            $transaction->update(['status'=>'void']);
        });
        return response()->json(['status'=>'success','message'=>'Transaksi berhasil di-void']);
    }

    public function summary(Request $request): JsonResponse
    {
        $date = $request->get('date', today()->toDateString());
        $data = Transaction::where('status','paid')->whereDate('paid_at', $date)
            ->selectRaw('COUNT(*) as total_transactions, COALESCE(SUM(total),0) as total_revenue, COALESCE(SUM(discount_amount),0) as total_discount')
            ->first();
        $byMethod = TransactionPayment::whereHas('transaction', fn($q)=>$q->where('status','paid')->whereDate('paid_at',$date))
            ->selectRaw('method, SUM(amount) as total')->groupBy('method')->get();
        return response()->json(['status'=>'success','data'=>['summary'=>$data,'by_payment_method'=>$byMethod]]);
    }
}
