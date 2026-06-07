<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\{Request,JsonResponse};
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    public function index(Request $request): JsonResponse {
        $users = User::select(['id','name','email','role','phone','is_active','last_login_at','created_at'])
            ->when($request->role, fn($q)=>$q->where('role',$request->role))
            ->when($request->search, fn($q)=>$q->where(fn($w)=>$w->where('name','like',"%{$request->search}%")->orWhere('email','like',"%{$request->search}%")))
            ->get();
        return response()->json(['status'=>'success','data'=>$users]);
    }
    public function store(Request $request): JsonResponse {
        $validated = $request->validate(['name'=>'required|string','email'=>'required|email|unique:users','password'=>'required|min:6','role'=>'required|in:admin,kasir,gudang,owner','phone'=>'nullable|string']);
        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        return response()->json(['status'=>'success','data'=>$user->only(['id','name','email','role','phone'])], 201);
    }
    public function show(User $user): JsonResponse { return response()->json(['status'=>'success','data'=>$user->only(['id','name','email','role','phone','is_active','created_at'])]); }
    public function update(Request $request, User $user): JsonResponse {
        $data = $request->only(['name','phone','role','is_active']);
        if ($request->password) $data['password'] = Hash::make($request->password);
        $user->update($data);
        return response()->json(['status'=>'success','data'=>$user->fresh()]);
    }
    public function destroy(User $user): JsonResponse { $user->delete(); return response()->json(['status'=>'success']); }
}
