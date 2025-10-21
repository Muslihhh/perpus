<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBorrow extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    $category = $request->input('category'); // Tambahkan filter kategori

    if ($search || $category) {
        // Jika ada pencarian atau filter kategori
        $books = Book::query()
            ->when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhereHas('category', fn($c) => $c->where('name', 'like', "%{$search}%"));
            })
            ->when($category, function ($q) use ($category) {
                $q->whereHas('category', fn($c) => $c->where('name', $category));
            })
            ->get();

        return view('index', [
            'books' => $books,
            'search' => $search,
            'category' => $category,
            'latestBooks' => collect(), // kosong supaya tidak error di view
            'novelBooks' => collect(),
            'comicBooks' => collect(),
            'educationBooks' => collect(),
            'categories' => \App\Models\Category::all(),
        ]);
    }

    // Jika tidak ada pencarian atau filter → tampilkan default kategori
    $books = Book::all();
    $latestBooks = Book::latest()->take(8)->get();
    $novelBooks = Book::whereHas('category', fn($q) => $q->where('name', 'Novel Remaja'))->take(8)->get();
    $comicBooks = Book::whereHas('category', fn($q) => $q->where('name', 'Komik'))->take(8)->get();
    $educationBooks = Book::whereHas('category', fn($q) => $q->where('name', 'Edukasi'))->take(8)->get();
    $categories = \App\Models\Category::all();

    return view('index', compact(
        'books',
        'latestBooks',
        'novelBooks',
        'comicBooks',
        'educationBooks',
        'categories'
    ));
}




    public function pinjam(Request $request)
    {
        $request->validate([
            'book_id'     => 'required|exists:books,id',
            'contact'     => 'required|string|max:255',
            'quantity'    => 'required|integer|min:1',
            'borrowed_at' => 'required|date',
            'due_at'      => 'required|date|after_or_equal:borrowed_at',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku sudah habis!');
        }

        if ($book->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi untuk jumlah yang dipinjam!');
        }

        $data = [
            'book_id'     => $book->id,
            'user_id'     => Auth::id(),
            'contact'     => $request->contact,
            'quantity'    => $request->quantity,
            'borrowed_at' => $request->borrowed_at,
            'due_at'      => $request->due_at,
            'status'      => 'dipinjam',
        ];
        Borrow::create($data);

        $book->decrement('stock', $request->quantity);

        return redirect()->back()->with('success', 'Buku berhasil dipinjam!');
    }

    public function detail($id)
    {
        $book = Book::findOrFail($id);
        return view('detail.detail', compact('book'));
    }
    public function delete($id)
    {
        Borrow::where('id', $id)->delete();
        // Logic to delete a borrow record
        return redirect()->back()->with('success', 'Borrow record deleted successfully!');
    }
    

    

}
