@extends('admin.layouts.app')

@section('content')

<h2>Add Category</h2>

<form method="POST" action="{{route('categories.store')}}">

    @csrf

    <div class="mb-3">

        <label>Name</label>

        <input class="form-control" type="text" name="name">

    </div>

    <button class="btn btn-success">Save</button>

</form>

@endsection