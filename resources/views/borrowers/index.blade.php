@extends('layouts.app')

@section('content')
<h2>Borrowers</h2>
<a href="{{ route('borrowers.create') }}" class="btn btn-primary mb-3">+ Add Borrower</a>
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>ID Number</th>
        <th>Section</th>
        <th>Actions</th>
    </tr>
    @foreach($borrowers as $borrower)
    <tr>
        <td>{{ $borrower->id }}</td>
        <td>{{ $borrower->last_name }}, {{ $borrower->first_name }}</td>
        <td>{{ $borrower->id_number }}</td>
        <td>{{ $borrower->section }}</td>
        <td>
            <a href="{{ route('borrowers.edit', $borrower->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('borrowers.destroy', $borrower->id) }}" method="POST" style="display:inline-block;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this borrower?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
