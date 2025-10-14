<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;

class UserBorrow extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('index', compact('books'));
    }

    public function pinjam(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        // Validate the request data
        $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $data = [
            'book_id' => $book->id,
            'borrower_name' => $request->name,
            'borrower_contact' => $request->contact,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'status' => 'borrowed',
        ];
        Borrow::create($data);

        // Here you would typically create a new borrow record in the database
        // For simplicity, we'll just return a success message

        return redirect()->back()->with('success', 'Book borrowed successfully!');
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
