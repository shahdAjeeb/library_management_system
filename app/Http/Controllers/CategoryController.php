<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('books')->get();

        return response()->json(['categories' => CategoryResource::collection($categories)], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar' => 'required_without:name_en|nullable|string|max:255|unique:categories,name_ar',
            'name_en' => 'required_without:name_ar|nullable|string|max:255|unique:categories,name_en',
        ]);

        $category = Category::create($validated);

        return response()->json([
            'message'  => __('messages.category_added'),
            'category' => new CategoryResource($category),
        ], 201);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name_ar' => 'sometimes|nullable|string|max:255|unique:categories,name_ar,' . $category->id,
            'name_en' => 'sometimes|nullable|string|max:255|unique:categories,name_en,' . $category->id,
        ]);

        $category->update($validated);

        return response()->json([
            'message'  => __('messages.category_updated'),
            'category' => new CategoryResource($category),
        ], 200);
    }

    public function search(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        $search = $request->name;

        $categories = Category::withCount('books')
            ->where('name_ar', 'LIKE', "%$search%")
            ->orWhere('name_en', 'LIKE', "%$search%")
            ->get();

        return response()->json(['categories' => CategoryResource::collection($categories)], 200);
    }

    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return response()->json(['message' => __('messages.category_has_books')], 409);
        }

        try {
            $category->delete();
        } catch (QueryException $e) {
            return response()->json(['message' => __('messages.category_delete_failed')], 409);
        }

        return response()->json(['message' => __('messages.category_deleted')], 200);
    }
}
