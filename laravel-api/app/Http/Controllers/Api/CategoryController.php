<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\{Request,JsonResponse};

class CategoryController extends Controller {
    public function index(Request $request): JsonResponse {
        $categories = Category::with('children')->whereNull('parent_id')->get();
        return response()->json(['status'=>'success','data'=>$categories]);
    }
    public function store(Request $request): JsonResponse {
        $validated = $request->validate(['name'=>'required|string','description'=>'nullable|string','icon'=>'nullable|string','parent_id'=>'nullable|exists:categories,id']);
        $validated['slug'] = Str::slug($validated['name'].'-'.time());
        return response()->json(['status'=>'success','data'=>Category::create($validated)], 201);
    }
    public function show(Category $category): JsonResponse { return response()->json(['status'=>'success','data'=>$category->load(['children','products'])]); }
    public function update(Request $request, Category $category): JsonResponse { $category->update($request->only(['name','description','icon','is_active','sort_order'])); return response()->json(['status'=>'success','data'=>$category->fresh()]); }
    public function destroy(Category $category): JsonResponse { $category->delete(); return response()->json(['status'=>'success']); }
}
