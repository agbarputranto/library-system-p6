<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total data
        $bookCount = Book::count();
        $memberCount = Member::count();
        $categoryCount = Category::count();

        // Menghitung transaksi peminjaman
        $borrowingCount = Borrowing::count();

        // Menghitung peminjaman yang belum dikembalikan
        $activeBorrowingCount = Borrowing::where('status', 'borrowed')->count();

        // Menghitung buku yang sudah dikembalikan
        $returnedCount = Borrowing::where('status', 'returned')->count();

        // Mengambil transaksi terbaru
        $recentBorrowings = Borrowing::with([
            'member',
            'user',
            'details.book'
        ])->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'bookCount',
            'memberCount',
            'categoryCount',
            'borrowingCount',
            'activeBorrowingCount',
            'returnedCount',
            'recentBorrowings'
        ));
    }
}