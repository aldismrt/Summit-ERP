<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\{Request,JsonResponse};

class PromotionController extends Controller {
    public function index(Request $request): JsonResponse {
        $q = Promotion::query();
        if ($request->filled('is_active')) $q->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        return response()->json(['status'=>'success','data'=>$q->latest()->get()]);
    }
    public function store(Request $request): JsonResponse {
        $validated = $request->validate(['code'=>'required|string|unique:promotions','name'=>'required|string','type'=>'required|in:percentage,fixed,buy_x_get_y,bundling','value'=>'required|numeric','start_date'=>'required|date','end_date'=>'required|date|after:start_date','min_purchase'=>'nullable|numeric','max_discount'=>'nullable|numeric','usage_limit'=>'nullable|integer','member_only'=>'boolean']);
        return response()->json(['status'=>'success','data'=>Promotion::create($validated)], 201);
    }
    public function show(Promotion $promotion): JsonResponse { return response()->json(['status'=>'success','data'=>$promotion]); }
    public function update(Request $request, Promotion $promotion): JsonResponse { $promotion->update($request->only(['name','value','start_date','end_date','min_purchase','max_discount','usage_limit','member_only','is_active','description'])); return response()->json(['status'=>'success','data'=>$promotion->fresh()]); }
    public function destroy(Promotion $promotion): JsonResponse { $promotion->delete(); return response()->json(['status'=>'success']); }
    public function validateCode(Request $request): JsonResponse {
        $promo = Promotion::where('code', $request->code)->first();
        if (!$promo) return response()->json(['status'=>'error','message'=>'Kode promo tidak valid'], 404);
        if (!$promo->is_valid) return response()->json(['status'=>'error','message'=>'Promo tidak aktif atau sudah habis'], 422);
        if ($request->total < $promo->min_purchase) return response()->json(['status'=>'error','message'=>"Minimum pembelian Rp ".number_format($promo->min_purchase,0,',','.')], 422);
        $discount = $promo->type==='percentage' ? min($request->total * $promo->value/100, $promo->max_discount??PHP_INT_MAX) : $promo->value;
        return response()->json(['status'=>'success','data'=>['promo'=>$promo,'discount_amount'=>$discount]]);
    }
}
