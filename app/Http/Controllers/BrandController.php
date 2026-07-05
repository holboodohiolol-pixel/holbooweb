<?php

namespace App\Http\Controllers;

use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::all();

        return view('home', compact('brands'));
    }

    public function show($id)
    {
        $brand = Brand::with('categories.products')->findOrFail($id);

        return view('brand.show', compact('brand'));
    }
}