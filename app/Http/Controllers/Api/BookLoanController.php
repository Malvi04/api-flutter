<?php 

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookLoan;
use Illuminate\Http\Request;

class BookLoanController extends Controller
{
    //  PINJAM BUKU
    public function store(Request $request)
    {
        $request->validate([
            'book_title' => 'required|string',
        ]);

        $loan = BookLoan::create([
            'user_id'   => auth()->id(),
            'book_title' => $request->book_title,
            'loan_date' => now(),
        ]);

        return response()->json([
            'message' => 'Buku berhasil dipinjam',
            'data' => $loan
        ], 201);
    }

    //  LIST BUKU YANG DIPINJAM USER
    public function myLoans()
    {
        $loans = BookLoan::where('user_id', auth()->id())->get();

        return response()->json($loans);
    }

    // KEMBALIKAN BUKU
    public function returnBook($id)
    {
        $loan = BookLoan::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $loan->update([
            'status' => 'dikembalikan',
            'return_date' => now()
        ]);

        return response()->json([
            'message' => 'Buku berhasil dikembalikan'
        ]);
    }
}
