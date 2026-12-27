<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
// BookController
use Illuminate\Database\QueryException;

class BookController extends Controller
{

public function index(Request $request)
{
    $query = Book::with('category')->latest();

    // المستخدم العادي بيشوف المتوفر فقط، والمالك بيشوف الكل
    if ($request->user()->role !== 'admin') {
        $query->whereColumn('freeQuantity', '>', 'reservedQuantity');
    }

    return response()->json(['books' => $query->get()], 200);
}

public function getByCategory(Request $request, $categoryId)
{
    $category = Category::find($categoryId);

    if (!$category) {
        return response()->json(['message' => 'التصنيف غير موجود'], 404);
    }

    $query = Book::where('category_id', $categoryId);

    if ($request->user()->role !== 'admin') {
        $query->whereColumn('freeQuantity', '>', 'reservedQuantity');
    }

    return response()->json([
        'category' => $category->name,
        'books'    => $query->get(),
    ], 200);
}


    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'name'         => 'required|string|max:255',
        //     'author'       => 'required|string|max:255',
        //     'freeQuantity' => 'required|integer|min:0',
        //     'price'        => 'required|numeric|min:0',
        //     'description'  => 'required|string',
        //     'category_id'  => 'required|exists:categories,id',
        // ]);

        // $book = Book::create($validated);

        // return response()->json([
        //     'message' => 'تمت إضافة الكتاب بنجاح',
        //     'book'    => $book->load('category')
        // ], 201);

        $validated = $request->validate([
        'name'         => 'required|string|max:255',
        'author'       => 'required|string|max:255',
        'freeQuantity' => 'required|integer|min:0',
        'price'        => 'required|numeric|min:0',
        'description'  => 'required|string',
        'category_id'  => 'required|exists:categories,id',
        'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('books', 'public');
    }

    $book = Book::create($validated);
    return response()->json([
                'message' => 'تمت إضافة الكتاب بنجاح',
                'book'    => $book,
            ], 201);
    }

public function search(Request $request)
{
    $request->validate(['name' => 'required|string']);

    $search = $request->input('name');

    $query = Book::with('category')
        ->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%$search%")
              ->orWhere('author', 'LIKE', "%$search%")
              ->orWhereHas('category', fn ($c) => $c->where('name', 'LIKE', "%$search%"));
        });

    if ($request->user()->role !== 'admin') {
        $query->whereColumn('freeQuantity', '>', 'reservedQuantity');
    }

    return response()->json(['books' => $query->get()], 200);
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
// BookController
public function update(Request $request, Book $book)
{
    $validated = $request->validate([
        'name'         => 'sometimes|string|max:255',
        'author'       => 'sometimes|string|max:255',
        'freeQuantity' => 'sometimes|integer|min:0',
        'price'        => 'sometimes|numeric|min:0',
        'description'  => 'sometimes|string',
        'category_id'  => 'sometimes|exists:categories,id',
        'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    // ما بيصير تنزلي الكمية تحت المحجوز
    if (isset($validated['freeQuantity']) && $validated['freeQuantity'] < $book->reservedQuantity) {
        return response()->json([
            'message' => "لا يمكن تقليل الكمية تحت المحجوز ({$book->reservedQuantity})",
        ], 422);
    }

    if ($request->hasFile('image')) {
    if ($book->image) {
        Storage::disk('public')->delete($book->image);
    }
    $validated['image'] = $request->file('image')->store('books', 'public');
    }

    $book->update($validated);

    return response()->json(['message' => 'تم تعديل الكتاب', 'book' => $book->load('category')], 200);
}


public function destroy(Book $book)
{
    if ($book->orders()->exists()) {
        return response()->json(['message' => 'لا يمكن حذف كتاب موجود ضمن طلبات'], 409);
    }

    try {
        $book->delete();
    } catch (QueryException $e) {
        return response()->json(['message' => 'لا يمكن حذف الكتاب لارتباطه ببيانات أخرى'], 409);
    }

    return response()->json(['message' => 'تم حذف الكتاب'], 200);
}

}
