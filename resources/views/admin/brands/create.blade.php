@extends('layouts.app')

@section('content')

<h2>Add Brand</h2>

<form method="POST" action="{{ route('brands.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Brand Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('brands.index') }}" class="btn btn-secondary">Back</a>
</form>

@endsection