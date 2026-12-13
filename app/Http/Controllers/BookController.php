<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Category;

class BookController extends Controller
{

    public function index()
{
    $books = Book::with('category')
                 ->whereColumn('freeQuantity', '>', 'reservedQuantity')//  جلب الكتب المتوفرة فقط (freeQuantity > reservedQuantity)
                 ->latest()
            //   ->take(10)
                 ->get();

    return response()->json([
        'books' => $books
    ], 200);
}


    public function getByCategory($categoryId)
{
    // التأكد إنو التصنيف موجود
    $category = Category::find($categoryId);

    if (!$category) {
        return response()->json([
            'message' => 'التصنيف غير موجود'
        ], 404);
    }

    // جلب الكتب المتوفرة فقط (freeQuantity > 0) التابعة لهذا التصنيف
    $books = Book::where('category_id', $categoryId)
                ->whereColumn('freeQuantity', '>', 'reservedQuantity')
                 ->get();

    return response()->json([
        'category' => $category->name,
        'books'    => $books
    ], 200);
}


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'author'       => 'required|string|max:255',
            'freeQuantity' => 'required|integer|min:0',
            'price'        => 'required|numeric|min:0',
            'description'  => 'required|string',
            'category_id'  => 'required|exists:categories,id',
        ]);

        $book = Book::create($validated);

        return response()->json([
            'message' => 'تمت إضافة الكتاب بنجاح',
            'book'    => $book->load('category')
        ], 201);
    }


   public function search(Request $request)
{
    $request->validate([
        'name' => 'required|string',
    ]);

    $search = $request->input('name');

    $books = Book::with('category')
        ->where('name', 'LIKE', '%' . $search . '%')
        ->orWhere('author', 'LIKE', '%' . $search . '%')
        ->orWhereHas('category', function ($q) use ($search) {
            $q->where('name', 'LIKE', '%' . $search . '%');
        })
        ->get();

    return response()->json([
        'books' => $books
    ], 200);
}

// الطلب الاساسي الثاني
public function show($id)
{
    $book = Book::with('category')->find($id);

    if (!$book) {
        return response()->json([
            'message' => 'Book not found'
        ], 404);
    }

    return response()->json([
        'book' => $book
    ], 200);
}

}
