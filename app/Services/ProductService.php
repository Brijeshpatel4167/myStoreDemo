<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function getAllProducts()
    {
        return Product::latest()->paginate(10);
    }

    public function createProduct($data)
    {
        return Product::create($data);
    }
}