<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Product, StockMovement};
use Illuminate\Http\{Request, JsonResponse};

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $q = Product::with(['category:id,name', 'supplier:id,name']);

        if ($request->search)    $q->where(function($w) use ($request) {
            $w->where('name','like',"%{$request->search}%")
              ->orWhere('code','like',"%{$request->search}%")
              ->orWhere('barcode','like',"%{$request->search}%")
              ->orWhere('brand','like',"%{$request->search}%");
        });
        if ($request->category_id) $q->where('category_id', $request->category_id);
        if ($request->supplier_id) $q->where('supplier_id', $request->supplier_id);
        if ($request->filled('is_active')) $q->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        if ($request->low_stock) $q->whereRaw('stock <= stock_min');
        if ($request->is_rentable) $q->where('is_rentable', true);

        $sortBy    = in_array($request->sort_by, ['name','sell_price','stock','created_at']) ? $request->sort_by : 'name';
        $sortOrder = $request->sort_order === 'desc' ? 'desc' : 'asc';
        $q->orderBy($sortBy, $sortOrder);

        $products = $q->paginate($request->get('per_page', 15));
        return response()->json(['status'=>'success','data'=>$products->items(),'meta'=>['current_page'=>$products->currentPage(),'last_page'=>$products->lastPage(),'total'=>$products->total()]]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code'         => 'required|string|unique:products',
            'name'         => 'required|string|max:255',
            'category_id'  => 'nullable|exists:categories,id',
            'supplier_id'  => 'nullable|exists:suppliers,id',
            'sell_price'   => 'required|numeric|min:0',
            'cost_price'   => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'stock_min'    => 'nullable|integer|min:0',
            'unit'         => 'nullable|string',
            'is_rentable'  => 'boolean',
            'rental_price_day' => 'nullable|numeric',
        ]);
        $product = Product::create($validated);
        if ($validated['stock'] > 0) {
            StockMovement::create(['product_id'=>$product->id,'type'=>'in','qty'=>$validated['stock'],'stock_before'=>0,'stock_after'=>$validated['stock'],'user_id'=>1,'notes'=>'Stok awal']);
        }
        return response()->json(['status'=>'success','message'=>'Produk berhasil ditambahkan','data'=>$product->load(['category','supplier'])], 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json(['status'=>'success','data'=>$product->load(['category','supplier','stockMovements'=>fn($q)=>$q->latest()->limit(10)->with('user:id,name')])]);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'sell_price'  => 'sometimes|numeric|min:0',
            'cost_price'  => 'sometimes|numeric|min:0',
            'stock_min'   => 'sometimes|integer|min:0',
            'is_active'   => 'boolean',
            'is_rentable' => 'boolean',
            'rental_price_day' => 'nullable|numeric',
        ]);
        $product->update($validated);
        return response()->json(['status'=>'success','message'=>'Produk diperbarui','data'=>$product->fresh(['category','supplier'])]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();
        return response()->json(['status'=>'success','message'=>'Produk dihapus']);
    }

    public function adjustStock(Request $request, Product $product): JsonResponse
    {
        $request->validate(['qty'=>'required|integer','type'=>'required|in:in,out,adjustment','notes'=>'nullable|string']);
        $before = $product->stock;
        $after  = $request->type === 'out' ? $before - abs($request->qty) : $before + abs($request->qty);
        if ($after < 0) return response()->json(['status'=>'error','message'=>'Stok tidak mencukupi'], 422);
        $product->update(['stock'=>$after]);
        StockMovement::create(['product_id'=>$product->id,'type'=>$request->type,'qty'=>$request->qty,'stock_before'=>$before,'stock_after'=>$after,'user_id'=>$request->user_id ?? 1,'notes'=>$request->notes]);
        return response()->json(['status'=>'success','data'=>['stock_before'=>$before,'stock_after'=>$after]]);
    }

    public function searchByBarcode(Request $request): JsonResponse
    {
        $product = Product::where('barcode', $request->barcode)->orWhere('code', $request->barcode)->with('category:id,name')->first();
        if (!$product) return response()->json(['status'=>'error','message'=>'Produk tidak ditemukan'], 404);
        return response()->json(['status'=>'success','data'=>$product]);
    }
}
