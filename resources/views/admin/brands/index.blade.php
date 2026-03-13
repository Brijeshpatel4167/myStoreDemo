@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Brands</h2>
    <a href="{{ route('brands.create') }}" class="btn btn-primary">Add Brand</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($brands as $brand)
        <tr>
            <td>{{ $brand->id }}</td>
            <td>{{ $brand->name }}</td>
            <td>{{ $brand->slug }}</td>
            <td>
                <a href="{{ route('brands.edit',$brand->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('brands.destroy',$brand->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this brand?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="mt-2">
    {{ $brands->links() }}
</div>

@endsection