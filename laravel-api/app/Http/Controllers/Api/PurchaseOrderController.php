<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{PurchaseOrder, PurchaseOrderItem, Product, StockMovement};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller {
    public function index(Request $request): JsonResponse {
        $q = PurchaseOrder::with(['supplier:id,name','user:id,name']);
        if ($request->status) $q->where('status', $request->status);
        if ($request->search) $q->where(fn($w)=>$w->where('po_number','like',"%{$request->search}%"));
        if ($request->supplier_id) $q->where('supplier_id', $request->supplier_id);
        $pos = $q->latest()->paginate($request->get('per_page',15));
        return response()->json(['status'=>'success','data'=>$pos->items(),'meta'=>['total'=>$pos->total(),'current_page'=>$pos->currentPage(),'last_page'=>$pos->lastPage()]]);
    }
    public function store(Request $request): JsonResponse {
        $request->validate(['supplier_id'=>'required|exists:suppliers,id','order_date'=>'required|date','expected_date'=>'nullable|date','items'=>'required|array|min:1','items.*.product_id'=>'required|exists:products,id','items.*.qty_ordered'=>'required|integer|min:1','items.*.unit_price'=>'required|numeric|min:0']);
        return DB::transaction(function() use ($request) {
            $subtotal = collect($request->items)->sum(fn($i)=>$i['qty_ordered']*$i['unit_price']);
            $po = PurchaseOrder::create(['po_number'=>'PO-'.now()->format('Ymd').'-'.str_pad(PurchaseOrder::whereDate('created_at',today())->count()+1,4,'0',STR_PAD_LEFT),'supplier_id'=>$request->supplier_id,'user_id'=>$request->user_id??1,'status'=>'draft','order_date'=>$request->order_date,'expected_date'=>$request->expected_date,'subtotal'=>$subtotal,'total'=>$subtotal,'notes'=>$request->notes]);
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                PurchaseOrderItem::create(['purchase_order_id'=>$po->id,'product_id'=>$product->id,'product_name'=>$product->name,'qty_ordered'=>$item['qty_ordered'],'qty_received'=>0,'unit_price'=>$item['unit_price'],'subtotal'=>$item['qty_ordered']*$item['unit_price']]);
            }
            return response()->json(['status'=>'success','data'=>$po->load(['items','supplier'])], 201);
        });
    }
    public function show(PurchaseOrder $purchaseOrder): JsonResponse { return response()->json(['status'=>'success','data'=>$purchaseOrder->load(['items.product','supplier','user:id,name'])]); }
    public function receive(Request $request, PurchaseOrder $purchaseOrder): JsonResponse {
        $request->validate(['items'=>'required|array','items.*.item_id'=>'required','items.*.qty_received'=>'required|integer|min:0']);
        return DB::transaction(function() use ($request, $purchaseOrder) {
            foreach ($request->items as $recv) {
                $item = PurchaseOrderItem::find($recv['item_id']);
                if (!$item) continue;
                $item->update(['qty_received'=>$item->qty_received + $recv['qty_received']]);
                $product = Product::find($item->product_id);
                if ($product && $recv['qty_received'] > 0) {
                    $before = $product->stock;
                    $product->increment('stock', $recv['qty_received']);
                    StockMovement::create(['product_id'=>$product->id,'type'=>'in','qty'=>$recv['qty_received'],'stock_before'=>$before,'stock_after'=>$before+$recv['qty_received'],'reference_type'=>'purchase_order','reference_id'=>$purchaseOrder->id,'user_id'=>1,'notes'=>"Terima PO {$purchaseOrder->po_number}"]);
                    $product->update(['cost_price'=>$item->unit_price]);
                }
            }
            $allReceived = $purchaseOrder->items->every(fn($i)=>$i->qty_received >= $i->qty_ordered);
            $purchaseOrder->update(['status'=>$allReceived?'received':'partial','received_date'=>$allReceived?today():null]);
            return response()->json(['status'=>'success','message'=>'Barang berhasil diterima']);
        });
    }
    public function destroy(PurchaseOrder $purchaseOrder): JsonResponse { if($purchaseOrder->status==='received') return response()->json(['status'=>'error','message'=>'PO sudah diterima tidak bisa dihapus'],422); $purchaseOrder->delete(); return response()->json(['status'=>'success']); }
}
