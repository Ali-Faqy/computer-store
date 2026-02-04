<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Resources\StoreCategoryRequest;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Str;
use App\Http\Resources\SubCategoryInCategoryResource;


class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::all();

        return response()->json(CategoryResource::collection($categories), 200);
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json([
            'message' => 'Category created successfully',
            'category' => CategoryResource::make($category)
        ], 201);
    }


    public function show(string $id)
{
    $category = Category::with('subCategories')->find($id);

    if (!$category) {
        return response()->json([
            'message' => 'Category not found'
        ], 404);
    }

    return response()->json([
        'id' => $category->id,
        'name' => $category->name,
        'slug' => $category->slug,
        'sub_categories' => SubCategoryInCategoryResource::collection(
            $category->subCategories
        ),
    ], 200);
}

    public function update(Request $request, string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }
        $category->name = $request->name ?? $category->name;
        $category->slug = Str::slug($category->name);
        $category->save();
        return response()->json([
            'message' => 'Category updated successfully',
            'category' => $category
        ], 200);
    }

    // public function destroy(string $id)
    // {
    //     $category = Category::find($id);
    //     if (!$category) {
    //         return response()->json(['message' => 'Category not found'], 404);
    //     }
    //     $category->delete();
    //     return response()->json(['message' => 'Category deleted successfully'], 200);
    // }
}
