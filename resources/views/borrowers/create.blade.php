@extends('layouts.app')

@section('content')
<h2>Add Borrower</h2>
<form action="{{ route('borrowers.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>ID Number</label>
        <input type="text" name="id_number" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Section</label>
        <input type="text" name="section" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>
@endsection
