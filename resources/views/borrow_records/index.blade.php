@extends('layouts.app')

@section('content')
<h2>Borrow Records</h2>
<a href="{{ route('borrow_records.create') }}" class="btn btn-primary mb-3">+ Add Record</a>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Book</th>
        <th>Borrower</th>
        <th>Borrowed Date</th>
        <th>Return Date</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    @foreach($records as $record)
    <tr>
        <td>{{ $record->id }}</td>
        <td>{{ $record->book->title }}</td>
        <td>{{ $record->borrower->last_name }}, {{ $record->borrower->first_name }}</td>
        <td>{{ $record->borrowed_date }}</td>
        <td>{{ $record->return_date ?? '-' }}</td>
        <td>{{ ucfirst($record->status) }}</td>
        <td>
            <a href="{{ route('borrow_records.edit', $record->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('borrow_records.destroy', $record->id) }}" method="POST" style="display:inline-block;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
