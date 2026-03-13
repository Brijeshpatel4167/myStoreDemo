@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')



@section('content')

<h2>Dashboard</h2>

<div class="row">

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">

                <h5>Total Products</h5>

                <p>{{App\Models\Product::count()}}</p>

            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">

                <h5>Total Categories</h5>

                <p>{{App\Models\Category::count()}}</p>

            </div>
        </div>
    </div>

</div>

@endsection