<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * GET /api/books
     * Katalog buku
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        // 🔍 search judul
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // 🎯 filter kategori
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // 📅 filter tahun
        if ($request->year) {
            $query->where('year', $request->year);
        }

        $books = $query->orderBy('title')->get();

        return response()->json([
            'success' => true,
            'total' => $books->count(),
            'data' => $books->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'category' => $book->category->name,
                    'pages' => $book->pages,
                    'year' => $book->year,
                    'stock' => $book->stock,
                    'cover' => $book->cover_url, // URL gambar
                ];
            })
        ]);
    }

    /**
     * GET /api/books/{id}
     * Detail buku
     */
    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'category' => $book->category->name,
                'pages' => $book->pages,
                'year' => $book->year,
                'stock' => $book->stock,
                'cover' => $book->cover_url,
            ]
        ]);
    }
}
