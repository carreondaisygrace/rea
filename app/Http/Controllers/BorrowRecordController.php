<?php

namespace App\Http\Controllers;

use App\Models\BorrowRecord;
use App\Models\Book;
use App\Models\Borrower;
use Illuminate\Http\Request;

class BorrowRecordController extends Controller
{
    public function index()
    {
        $records = BorrowRecord::with(['book', 'borrower'])->get();
        return view('borrow_records.index', compact('records'));
    }

    public function create()
    {
        $books = Book::all();
        $borrowers = Borrower::all();
        return view('borrow_records.create', compact('books', 'borrowers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_id' => 'required|exists:borrowers,id',
            'borrowed_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:borrowed_date',
            'status' => 'required|in:borrowed,returned',
        ]);

        BorrowRecord::create($request->all());

        return redirect()->route('borrow_records.index')->with('success', 'Borrow record added successfully.');
    }

    public function edit(BorrowRecord $borrow_record)
    {
        $books = Book::all();
        $borrowers = Borrower::all();
        return view('borrow_records.edit', [
            'record' => $borrow_record,
            'books' => $books,
            'borrowers' => $borrowers
        ]);
    }

    public function update(Request $request, BorrowRecord $borrow_record)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_id' => 'required|exists:borrowers,id',
            'borrowed_date' => 'required|date',
            'return_date' => 'nullable|date|after_or_equal:borrowed_date',
            'status' => 'required|in:borrowed,returned',
        ]);

        $borrow_record->update($request->all());

        return redirect()->route('borrow_records.index')->with('success', 'Borrow record updated successfully.');
    }

    public function destroy(BorrowRecord $borrow_record)
    {
        $borrow_record->delete();
        return redirect()->route('borrow_records.index')->with('success', 'Borrow record deleted successfully.');
    }
}
