<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{



    public function index()
    {
        $categories = Category::all();

         return response()->json([
             'categories' => $categories
        ], 200);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create($validated);

        return response()->json([
            'message' => 'تمت إضافة التصنيف بنجاح',
            'category' => $category
        ], 201);
    }



    public function search(Request $request)
        {
        $request->validate([
             'name' => 'required|string',
          ]);

       $categories = Category::where('name', 'LIKE', '%' . $request->name . '%')->get();

      return response()->json([
          'categories' => $categories
      ], 200);

    }
}
