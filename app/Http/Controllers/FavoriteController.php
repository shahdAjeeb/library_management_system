<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;

use Illuminate\Http\Request;

class FavoriteController extends Controller
{

    // عرض كتب المفضلة للمستخدم
    public function index(Request $request)
    {
        $favorites = $request->user()->favorites()->with('category')->latest('favorites.created_at')->get();

        return response()->json([
            'favorites' => BookResource::collection($favorites),
        ], 200);
    }

    // إضافة أو إزالة كتاب من المفضلة (Toggle)
    public function toggle(Request $request, Book $book)
    {
        $result = $request->user()->favorites()->toggle($book->id);
        $isFavorite = count($result['attached']) > 0;

        $message = $isFavorite
            ? (app()->getLocale() === 'ar' ? 'تمت إضافة الكتاب إلى المفضلة' : 'Book added to favorites')
            : (app()->getLocale() === 'ar' ? 'تمت إزالة الكتاب من المفضلة' : 'Book removed from favorites');

        return response()->json([
            'message'     => $message,
            'is_favorite' => $isFavorite,
        ], 200);
    }
}

