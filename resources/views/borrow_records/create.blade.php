@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">➕ Add Borrow Record</h2>
    <a href="{{ route('borrow_records.index') }}" class="btn btn-secondary mb-3">← Back to Records</a>

    <form action="{{ route('borrow_records.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Book</label>
            <select name="book_id" class="form-control" required>
                <option value="">-- Select Book --</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}">{{ $book->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Borrower</label>
            <select name="borrower_id" class="form-control" required>
                <option value="">-- Select Borrower --</option>
                @foreach($borrowers as $borrower)
                    <option value="{{ $borrower->id }}">
                        {{ $borrower->last_name }}, {{ $borrower->first_name }} ({{ $borrower->id_number }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Borrowed Date</label>
            <input type="date" name="borrowed_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Return Date</label>
            <input type="date" name="return_date" class="form-control">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="borrowed">Borrowed</option>
                <option value="returned">Returned</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Save Record</button>
    </form>
</div>
@endsection
