@extends('admin.layouts.app')

@section('content')

<h2>Add Product</h2>

<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input class="form-control" name="name" required>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control" required>
            <option value="">Select</option>
            @foreach($categories as $cat)
            <option value="{{$cat->id}}">{{$cat->name}}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Brand</label>
        <select name="brand_id" class="form-control">
            <option value="">Select</option>
            @foreach($brands as $brand)
            <option value="{{$brand->id}}">{{$brand->name}}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Thumbnail</label>
        <input type="file" name="thumbnail" class="form-control">
    </div>

    <div class="mb-3">
        <label>Gallery Images</label>
        <input type="file" name="images[]" class="form-control" multiple>
    </div>

    <div class="mb-3">
        <label>Variants</label>
        <div id="variant-wrapper">
            <div class="row mb-2">
                <div class="col"><input name="variant[0][size]" placeholder="Size" class="form-control"></div>
                <div class="col"><input name="variant[0][color]" placeholder="Color" class="form-control"></div>
                <div class="col"><input name="variant[0][stock]" placeholder="Stock" class="form-control" type="number"></div>
                <div class="col"><button type="button" class="btn btn-success add-variant">+</button></div>
            </div>
        </div>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>

</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let counter = 1;
    $('.add-variant').click(function() {
        let html = '<div class="row mb-2">' +
            '<div class="col"><input name="variant[' + counter + '][size]" placeholder="Size" class="form-control"></div>' +
            '<div class="col"><input name="variant[' + counter + '][color]" placeholder="Color" class="form-control"></div>' +
            '<div class="col"><input name="variant[' + counter + '][stock]" placeholder="Stock" class="form-control" type="number"></div>' +
            '<div class="col"><button type="button" class="btn btn-danger remove-variant">-</button></div>' +
            '</div>';
        $('#variant-wrapper').append(html);
        counter++;
    });

    $(document).on('click', '.remove-variant', function() {
        $(this).closest('.row').remove();
    });
</script>

@endsection