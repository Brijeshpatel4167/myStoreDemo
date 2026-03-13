<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category','brand');

        if($request->search){
            $query->where('name','like','%'.$request->search.'%');
        }

        $products = $query->latest()->paginate(10);

        return view('admin.products.index',compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.create',compact('categories','brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'price'=>'required',
            'thumbnail'=>'nullable|image',
            'images.*'=>'nullable|image',
        ]);

        $thumbnail = null;
        if($request->hasFile('thumbnail')){
            $file = $request->file('thumbnail');
            $name = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('products'),$name);
            $thumbnail = $name;
        }

        $product = Product::create([
            'category_id'=>$request->category_id,
            'brand_id'=>$request->brand_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'sku'=>rand(10000,99999),
            'description'=>$request->description,
            'price'=>$request->price,
            'stock'=>$request->stock,
            'thumbnail'=>$thumbnail
        ]);

        // Multiple Images
        if($request->hasFile('images')){
            foreach($request->file('images') as $file){
                $name = time().rand(1,999).'.'.$file->getClientOriginalExtension();
                $file->move(public_path('products'),$name);
                ProductImage::create([
                    'product_id'=>$product->id,
                    'image'=>$name
                ]);
            }
        }

        // Variants
        if($request->variant){
            foreach($request->variant as $var){
                ProductVariant::create([
                    'product_id'=>$product->id,
                    'size'=>$var['size'] ?? null,
                    'color'=>$var['color'] ?? null,
                    'stock'=>$var['stock'] ?? 0
                ]);
            }
        }

        return redirect()->route('products.index')->with('success','Product Added');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.edit',compact('product','categories','brands'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'=>'required',
            'price'=>'required',
            'thumbnail'=>'nullable|image',
            'images.*'=>'nullable|image',
        ]);

        $thumbnail = $product->thumbnail;

        if($request->hasFile('thumbnail')){
            $file = $request->file('thumbnail');
            $name = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('products'),$name);
            $thumbnail = $name;
        }

        $product->update([
            'category_id'=>$request->category_id,
            'brand_id'=>$request->brand_id,
            'name'=>$request->name,
            'slug'=>Str::slug($request->name),
            'description'=>$request->description,
            'price'=>$request->price,
            'stock'=>$request->stock,
            'thumbnail'=>$thumbnail
        ]);

        // Add New Images
        if($request->hasFile('images')){
            foreach($request->file('images') as $file){
                $name = time().rand(1,999).'.'.$file->getClientOriginalExtension();
                $file->move(public_path('products'),$name);
                ProductImage::create([
                    'product_id'=>$product->id,
                    'image'=>$name
                ]);
            }
        }

        // Update Variants
        if($request->variant){
            // delete old variants
            $product->variants()->delete();
            foreach($request->variant as $var){
                ProductVariant::create([
                    'product_id'=>$product->id,
                    'size'=>$var['size'] ?? null,
                    'color'=>$var['color'] ?? null,
                    'stock'=>$var['stock'] ?? 0
                ]);
            }
        }

        return redirect()->route('products.index')->with('success','Product Updated');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success','Product Deleted');
    }
}