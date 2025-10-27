@extends('layouts.app')

@section('content')
<h2>Edit Borrower</h2>
<form action="{{ route('borrowers.update', $borrower->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ $borrower->last_name }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" value="{{ $borrower->first_name }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>ID Number</label>
        <input type="text" name="id_number" value="{{ $borrower->id_number }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Section</label>
        <input type="text" name="section" value="{{ $borrower->section }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
</form>
@endsection
