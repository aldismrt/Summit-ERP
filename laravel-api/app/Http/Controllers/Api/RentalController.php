<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\{Rental, RentalItem, Product, StockMovement};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\DB;

class RentalController extends Controller {
    public function index(Request $request): JsonResponse {
        $q = Rental::with(['customer:id,name,member_code','user:id,name']);
        if ($request->status) $q->where('status', $request->status);
        if ($request->search) $q->where(fn($w)=>$w->where('rental_number','like',"%{$request->search}%"));
        $rentals = $q->latest()->paginate($request->get('per_page',15));
        return response()->json(['status'=>'success','data'=>$rentals->items(),'meta'=>['total'=>$rentals->total(),'current_page'=>$rentals->currentPage(),'last_page'=>$rentals->lastPage()]]);
    }
    public function store(Request $request): JsonResponse {
        $request->validate(['customer_id'=>'required|exists:customers,id','start_date'=>'required|date','expected_return_date'=>'required|date|after:start_date','items'=>'required|array|min:1','items.*.product_id'=>'required|exists:products,id','items.*.qty'=>'required|integer|min:1','deposit'=>'nullable|numeric']);
        return DB::transaction(function() use ($request) {
            $total = 0;
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $days = now()->parse($request->start_date)->diffInDays($request->expected_return_date) ?: 1;
                $total += $product->rental_price_day * $item['qty'] * $days;
            }
            $rental = Rental::create(['rental_number'=>'RNT-'.now()->format('Ymd').'-'.str_pad(Rental::whereDate('created_at',today())->count()+1,3,'0',STR_PAD_LEFT),'customer_id'=>$request->customer_id,'user_id'=>$request->user_id??1,'start_date'=>$request->start_date,'expected_return_date'=>$request->expected_return_date,'total_price'=>$total,'deposit'=>$request->deposit??0,'id_card_number'=>$request->id_card_number]);
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $days = now()->parse($request->start_date)->diffInDays($request->expected_return_date) ?: 1;
                RentalItem::create(['rental_id'=>$rental->id,'product_id'=>$product->id,'product_name'=>$product->name,'qty'=>$item['qty'],'price_per_day'=>$product->rental_price_day,'days'=>$days,'subtotal'=>$product->rental_price_day*$item['qty']*$days,'condition_out'=>'good']);
                $before=$product->stock; $product->decrement('stock',$item['qty']);
                StockMovement::create(['product_id'=>$product->id,'type'=>'rental_out','qty'=>-$item['qty'],'stock_before'=>$before,'stock_after'=>$before-$item['qty'],'reference_type'=>'rental','reference_id'=>$rental->id,'user_id'=>$request->user_id??1]);
            }
            return response()->json(['status'=>'success','data'=>$rental->load(['items','customer'])], 201);
        });
    }
    public function show(Rental $rental): JsonResponse { return response()->json(['status'=>'success','data'=>$rental->load(['items.product','customer','user:id,name'])]); }
    public function returnRental(Request $request, Rental $rental): JsonResponse {
        $request->validate(['items'=>'required|array','items.*.rental_item_id'=>'required','items.*.condition_in'=>'required|in:good,minor_damage,major_damage']);
        return DB::transaction(function() use ($request, $rental) {
            $lateFee = 0;
            if (now()->toDateString() > $rental->expected_return_date) {
                $overdueDays = now()->diffInDays($rental->expected_return_date);
                $lateFee = $overdueDays * $rental->items->sum(fn($i)=>$i->price_per_day * $i->qty) * 0.1;
            }
            foreach ($request->items as $item) {
                $rentalItem = RentalItem::find($item['rental_item_id']);
                if ($rentalItem) {
                    $rentalItem->update(['condition_in'=>$item['condition_in']]);
                    $product = Product::find($rentalItem->product_id);
                    if ($product) { $before=$product->stock; $product->increment('stock',$rentalItem->qty); StockMovement::create(['product_id'=>$product->id,'type'=>'rental_in','qty'=>$rentalItem->qty,'stock_before'=>$before,'stock_after'=>$before+$rentalItem->qty,'reference_type'=>'rental','reference_id'=>$rental->id,'user_id'=>1]); }
                }
            }
            $rental->update(['status'=>'returned','actual_return_date'=>today(),'late_fee'=>$lateFee]);
            return response()->json(['status'=>'success','message'=>'Alat berhasil dikembalikan','data'=>['late_fee'=>$lateFee]]);
        });
    }
}
