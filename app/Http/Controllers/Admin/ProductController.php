<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['brand', 'category'])
                    ->latest()
                    ->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $brands = Brand::all();
        $categories = Category::all();

        return view('admin.products.create', compact('brands', 'categories'));
    }

    public function store(Request $request)

{
    $request->validate([
        'brand_id' => 'required|exists:brands,id',
        'category_id' => 'required|exists:categories,id',
        'model' => 'required|max:255',
        'name' => 'required|max:255',
        'description' => 'nullable',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'status' => 'required|boolean',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $image = null;

    if ($request->hasFile('image')) {
        $image = $request->file('image')->store('products', 'public');
    }

    Product::create([
        'brand_id' => $request->brand_id,
        'category_id' => $request->category_id,
        'model' => $request->model,
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
        'status' => $request->status,
        'image' => $image,
    ]);

    return redirect()->route('products.index')
        ->with('success', 'Бүтээгдэхүүн амжилттай нэмэгдлээ.');
}

    public function show(Product $product)
    {
        //
    }

    public function edit(Product $product)
{
    $brands = Brand::all();
    $categories = Category::all();

    return view(
        'admin.products.edit',
        compact('product', 'brands', 'categories')
    );
}

public function update(Request $request, Product $product)
{
    $request->validate([
        'brand_id' => 'required|exists:brands,id',
        'category_id' => 'required|exists:categories,id',
        'model' => 'required|max:255',
        'name' => 'required|max:255',
        'description' => 'nullable',
        'price' => 'required|numeric',
        'stock' => 'required|integer',
        'status' => 'required|boolean',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('image')) {

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->image = $request->file('image')
            ->store('products', 'public');
    }

    $product->brand_id = $request->brand_id;
    $product->category_id = $request->category_id;
    $product->model = $request->model;
    $product->name = $request->name;
    $product->description = $request->description;
    $product->price = $request->price;
    $product->stock = $request->stock;
    $product->status = $request->status;

    $product->save();

    return redirect()->route('products.index')
        ->with('success', 'Бүтээгдэхүүн шинэчлэгдлээ.');
}

    public function destroy(Product $product)
{
    if ($product->image) {
        Storage::disk('public')->delete($product->image);
    }

    $product->delete();

    return redirect()->route('products.index')
        ->with('success', 'Бүтээгдэхүүн устгагдлаа.');
}
}