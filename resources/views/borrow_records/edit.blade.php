@extends('layouts.app')

@section('content')
<h2>Edit Borrow Record</h2>
<form action="{{ route('borrow_records.update', $record->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Book</label>
        <select name="book_id" class="form-control" required>
            @foreach($books as $book)
                <option value="{{ $book->id }}" {{ $record->book_id == $book->id ? 'selected' : '' }}>
                    {{ $book->title }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Borrower</label>
        <select name="borrower_id" class="form-control" required>
            @foreach($borrowers as $borrower)
                <option value="{{ $borrower->id }}" {{ $record->borrower_id == $borrower->id ? 'selected' : '' }}>
                    {{ $borrower->last_name }}, {{ $borrower->first_name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Borrowed Date</label>
        <input type="date" name="borrowed_date" value="{{ $record->borrowed_date }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Return Date</label>
        <input type="date" name="return_date" value="{{ $record->return_date }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="borrowed" {{ $record->status == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
            <option value="returned" {{ $record->status == 'returned' ? 'selected' : '' }}>Returned</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
