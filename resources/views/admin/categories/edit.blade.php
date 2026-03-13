@extends('admin.layouts.app')

@section('content')

<h2>Edit Category</h2>

<form method="POST" action="{{route('categories.update',$category->id)}}">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label>Name</label>

        <input class="form-control" type="text"
            value="{{$category->name}}"
            name="name">

    </div>

    <button class="btn btn-success">Update</button>

</form>

@endsection