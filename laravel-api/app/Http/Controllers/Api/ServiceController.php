<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\{Request, JsonResponse};

class ServiceController extends Controller {
    public function index(Request $request): JsonResponse {
        $q = Service::with(['customer:id,name,phone','user:id,name','technician:id,name']);
        if ($request->status) $q->where('status', $request->status);
        if ($request->search) $q->where(fn($w)=>$w->where('service_number','like',"%{$request->search}%")->orWhere('item_name','like',"%{$request->search}%"));
        $services = $q->latest()->paginate($request->get('per_page',15));
        return response()->json(['status'=>'success','data'=>$services->items(),'meta'=>['total'=>$services->total(),'current_page'=>$services->currentPage(),'last_page'=>$services->lastPage()]]);
    }
    public function store(Request $request): JsonResponse {
        $validated = $request->validate(['customer_id'=>'nullable|exists:customers,id','item_name'=>'required|string','item_brand'=>'nullable|string','complaint'=>'required|string','estimated_cost'=>'nullable|numeric','estimated_done_date'=>'nullable|date']);
        $validated['service_number'] = 'SRV-'.now()->format('Ymd').'-'.str_pad(Service::whereDate('created_at',today())->count()+1,3,'0',STR_PAD_LEFT);
        $validated['user_id']   = $request->user_id ?? 1;
        $validated['status']    = 'received';
        $service = Service::create($validated);
        return response()->json(['status'=>'success','data'=>$service->load('customer')], 201);
    }
    public function show(Service $service): JsonResponse { return response()->json(['status'=>'success','data'=>$service->load(['customer','user:id,name','technician:id,name'])]); }
    public function update(Request $request, Service $service): JsonResponse {
        $service->update($request->only(['status','technician_id','diagnosis','action_taken','estimated_cost','final_cost','estimated_done_date','actual_done_date']));
        return response()->json(['status'=>'success','data'=>$service->fresh()]);
    }
    public function destroy(Service $service): JsonResponse { $service->delete(); return response()->json(['status'=>'success']); }
}
