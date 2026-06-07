<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\{Request, JsonResponse};

class CustomerController extends Controller {
    public function index(Request $request): JsonResponse {
        $q = Customer::query();
        if ($request->search) $q->where(fn($w)=>$w->where('name','like',"%{$request->search}%")->orWhere('phone','like',"%{$request->search}%")->orWhere('member_code','like',"%{$request->search}%"));
        if ($request->tier)   $q->where('tier', $request->tier);
        if ($request->experience_level) $q->where('experience_level', $request->experience_level);
        $customers = $q->latest()->paginate($request->get('per_page',15));
        return response()->json(['status'=>'success','data'=>$customers->items(),'meta'=>['current_page'=>$customers->currentPage(),'last_page'=>$customers->lastPage(),'total'=>$customers->total()]]);
    }

    public function store(Request $request): JsonResponse {
        $validated = $request->validate(['name'=>'required|string','phone'=>'nullable|string','email'=>'nullable|email','birthdate'=>'nullable|date','gender'=>'nullable|in:male,female','experience_level'=>'nullable|in:beginner,intermediate,expert','shoe_size'=>'nullable|string','carrier_size'=>'nullable|string']);
        $validated['member_code'] = 'MBR-' . strtoupper(substr($validated['name'],0,3)) . now()->format('ymd') . str_pad(Customer::count()+1,3,'0',STR_PAD_LEFT);
        $validated['joined_at']   = now();
        $customer = Customer::create($validated);
        return response()->json(['status'=>'success','message'=>'Member berhasil didaftarkan','data'=>$customer], 201);
    }

    public function show(Customer $customer): JsonResponse {
        return response()->json(['status'=>'success','data'=>$customer->load(['transactions'=>fn($q)=>$q->latest()->limit(10),'rentals'=>fn($q)=>$q->latest()->limit(5),'pointTransactions'=>fn($q)=>$q->latest()->limit(10)])]);
    }

    public function update(Request $request, Customer $customer): JsonResponse {
        $customer->update($request->only(['name','phone','email','address','birthdate','shoe_size','carrier_size','mountains_climbed','experience_level','is_active']));
        return response()->json(['status'=>'success','data'=>$customer->fresh()]);
    }
    public function destroy(Customer $customer): JsonResponse { $customer->delete(); return response()->json(['status'=>'success']); }
}
