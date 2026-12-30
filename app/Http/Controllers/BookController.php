<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // كل الكتب (المتاح وغير المتاح) - الفرونت بيعرض badge حسب available_quantity
    public function index()
    {
        $books = Book::with('category')->latest()->get();

        return response()->json(['books' => BookResource::collection($books)], 200);
    }

    public function getByCategory($categoryId)
    {
        $category = Category::find($categoryId);

        if (!$category) {
            return response()->json(['message' => __('messages.category_not_found')], 404);
        }

        $books = Book::with('category')
            ->where('category_id', $categoryId)
            ->latest()
            ->get();

        return response()->json([
            'category' => $category->name,
            'books'    => BookResource::collection($books),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_ar'        => 'required_without:name_en|nullable|string|max:255',
            'name_en'        => 'required_without:name_ar|nullable|string|max:255',
            'author_ar'      => 'required_without:author_en|nullable|string|max:255',
            'author_en'      => 'required_without:author_ar|nullable|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'freeQuantity'   => 'required|integer|min:0',
            'price'          => 'required|numeric|min:0',
            'category_id'    => 'required|exists:categories,id',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        $book = Book::create($validated);

        return response()->json([
            'message' => __('messages.book_added'),
            'book'    => new BookResource($book->fresh('category')),
        ], 201);
    }

    public function search(Request $request)
    {
        $request->validate(['name' => 'required|string']);

        $search = $request->input('name');

        $books = Book::with('category')
            ->where(function ($q) use ($search) {
                $q->where('name_ar', 'LIKE', "%$search%")
                  ->orWhere('name_en', 'LIKE', "%$search%")
                  ->orWhere('author_ar', 'LIKE', "%$search%")
                  ->orWhere('author_en', 'LIKE', "%$search%")
                  ->orWhereHas('category', fn ($c) => $c
                      ->where('name_ar', 'LIKE', "%$search%")
                      ->orWhere('name_en', 'LIKE', "%$search%"));
            })
            ->latest()
            ->get();

        return response()->json(['books' => BookResource::collection($books)], 200);
    }

    public function show($id)
    {
        $book = Book::with('category')->find($id);

        if (!$book) {
            return response()->json(['message' => __('messages.book_not_found')], 404);
        }

        return response()->json(['book' => new BookResource($book)], 200);
    }

    // ملاحظة: لتعديل مع صورة بالـ Postman استعملي POST مع حقل _method = PUT (form-data)
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'name_ar'        => 'sometimes|nullable|string|max:255',
            'name_en'        => 'sometimes|nullable|string|max:255',
            'author_ar'      => 'sometimes|nullable|string|max:255',
            'author_en'      => 'sometimes|nullable|string|max:255',
            'description_ar' => 'sometimes|nullable|string',
            'description_en' => 'sometimes|nullable|string',
            'freeQuantity'   => 'sometimes|integer|min:0',
            'price'          => 'sometimes|numeric|min:0',
            'category_id'    => 'sometimes|exists:categories,id',
            'image'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if (isset($validated['freeQuantity']) && $validated['freeQuantity'] < $book->reservedQuantity) {
            return response()->json([
                'message' => __('messages.qty_below_reserved', ['reserved' => $book->reservedQuantity]),
            ], 422);
        }

        if ($request->hasFile('image')) {
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($validated);

        return response()->json([
            'message' => __('messages.book_updated'),
            'book'    => new BookResource($book->fresh('category')),
        ], 200);
    }

    public function destroy(Book $book)
    {
        if ($book->orders()->exists()) {
            return response()->json(['message' => __('messages.book_in_orders')], 409);
        }

        try {
            $image = $book->image;
            $book->delete();

            if ($image) {
                Storage::disk('public')->delete($image);
            }
        } catch (QueryException $e) {
            return response()->json(['message' => __('messages.book_delete_failed')], 409);
        }

        return response()->json(['message' => __('messages.book_deleted')], 200);
    }
}
