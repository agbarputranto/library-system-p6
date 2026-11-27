<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // Menampilkan riwayat peminjaman
    public function index()
    {
        $borrowings = Borrowing::with([
            'member',
            'user',
            'details.book'
        ])->latest()->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // Menampilkan formulir peminjaman
    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    // Menyimpan transaksi peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $book = Book::whereKey($validated['book_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($book->stock < $validated['quantity']) {
                    throw new \Exception('Stok buku tidak mencukupi.');
                }

                $borrowing = Borrowing::create([
                    'user_id' => auth()->id(),
                    'member_id' => $validated['member_id'],
                    'borrowing_date' => now()->toDateString(),
                    'due_date' => now()->addDays(7)->toDateString(),
                    'status' => 'borrowed',
                ]);

                $borrowing->details()->create([
                    'book_id' => $book->id,
                    'quantity' => $validated['quantity'],
                ]);

                $book->decrement('stock', $validated['quantity']);
            });
        } catch (\Exception $e) {
            return back()->withInput()->withErrors([
                'borrowing' => $e->getMessage()
            ]);
        }

        return redirect()->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil disimpan.');
    }

    // Memproses pengembalian buku
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return back()->withErrors([
                'borrowing' => 'Buku ini sudah dikembalikan.'
            ]);
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->status === 'returned') {
                throw new \Exception('Buku ini sudah dikembalikan.');
            }

            $borrowing->load('details');

            foreach ($borrowing->details as $detail) {
                $book = Book::whereKey($detail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $book->increment('stock', $detail->quantity);
            }

            $borrowing->update([
                'return_date' => now()->toDateString(),
                'status' => 'returned',
            ]);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}