@extends('admin.layouts.app')

@section('content')

<h2>Edit Brand</h2>

<form method="POST" action="{{ route('brands.update',$brand->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Brand Name</label>
        <input type="text" name="name" class="form-control" value="{{ $brand->name }}" required>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('brands.index') }}" class="btn btn-secondary">Back</a>
</form>

@endsection