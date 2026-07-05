<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('brand')->latest()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $brands = Brand::all();

        return view('admin.categories.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|max:255',
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Category амжилттай нэмэгдлээ.');
    }

    public function edit(Category $category)
    {
        $brands = Brand::all();

        return view('admin.categories.edit', compact('category','brands'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|max:255',
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')
            ->with('success', 'Category шинэчлэгдлээ.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category устгагдлаа.');
    }
}