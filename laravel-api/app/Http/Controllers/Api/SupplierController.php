<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\{Request, JsonResponse};

class SupplierController extends Controller {
    public function index(Request $request): JsonResponse {
        $q = Supplier::query();
        if ($request->search) $q->where(fn($w)=>$w->where('name','like',"%{$request->search}%")->orWhere('code','like',"%{$request->search}%")->orWhere('contact_person','like',"%{$request->search}%"));
        if ($request->filled('is_active')) $q->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        $suppliers = $q->latest()->paginate($request->get('per_page',15));
        return response()->json(['status'=>'success','data'=>$suppliers->items(),'meta'=>['total'=>$suppliers->total(),'current_page'=>$suppliers->currentPage(),'last_page'=>$suppliers->lastPage()]]);
    }
    public function store(Request $request): JsonResponse {
        $validated = $request->validate(['name'=>'required|string','contact_person'=>'nullable|string','phone'=>'nullable|string','email'=>'nullable|email','address'=>'nullable|string','city'=>'nullable|string','payment_terms'=>'nullable|integer']);
        $validated['code'] = 'SUP-' . str_pad(Supplier::count()+1, 4,'0',STR_PAD_LEFT);
        $supplier = Supplier::create($validated);
        return response()->json(['status'=>'success','data'=>$supplier], 201);
    }
    public function show(Supplier $supplier): JsonResponse { return response()->json(['status'=>'success','data'=>$supplier->load(['products:id,name,code,stock','purchaseOrders'=>fn($q)=>$q->latest()->limit(10)])]); }
    public function update(Request $request, Supplier $supplier): JsonResponse { $supplier->update($request->only(['name','contact_person','phone','email','address','city','bank_name','bank_account','bank_holder','payment_terms','is_active','notes'])); return response()->json(['status'=>'success','data'=>$supplier->fresh()]); }
    public function destroy(Supplier $supplier): JsonResponse { $supplier->delete(); return response()->json(['status'=>'success']); }
}
