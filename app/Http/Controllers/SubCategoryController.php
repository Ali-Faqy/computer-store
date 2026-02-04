<?php

namespace App\Http\Controllers;

use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Http\Resources\SubCategoryResource;
use Illuminate\Support\Str;
use App\Http\Requests\SubCategoryRequest;
use App\Http\Resources\ProductResource;




class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subCategories = SubCategory::all();
        return response()->json(SubcategoryResource::collection($subCategories), 200);
    }

     public function store(SubCategoryRequest $request)
    {
        $subCategory = SubCategory::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
        ]);

        return response()->json([
            'message' => 'SubCategory created successfully',
            'subCategory' => SubCategoryResource::make($subCategory)
        ], 201);
    }

    public function show(string $id)
    {
        $subCategory = SubCategory::with('products')->findOrFail($id);
        return response()->json([
            'subCategory' => SubCategoryResource::make($subCategory),
            'products' => ProductResource::collection($subCategory->products)
        ], 200);
    }

    public function update(SubCategoryRequest $request, String $id)
    {
        $subCategory = SubCategory::findOrFail($id);
        $slug = $this->makeUniqueSlug($request->name, $subCategory->id);
        $subCategory->update([
            'name' => $request->name,
            'slug' => $slug,
            'category_id' => $request->category_id,
        ]);

        $subCategory->load('category');

        return response()->json([
            'message' => 'SubCategory updated successfully',
            'subCategory' => SubCategoryResource::make($subCategory)
        ], 200);
    }

    public function destroy(SubCategory $subCategory)
    {
        //
    }

    private function makeUniqueSlug($name, $id = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $i = 1;

        while(SubCategory::where('slug', $slug)
            ->when($id, fn($q) => $q->where('id', '!=', $id))
            ->exists()) {
            $slug = $originalSlug . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
