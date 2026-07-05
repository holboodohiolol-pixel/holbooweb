@extends('layouts.admin')

@section('content')

<h2>Бүтээгдэхүүн засах</h2>

<hr>

<form action="{{ route('products.update', $product->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Брэнд</label>

        <select name="brand_id" class="form-control">

            @foreach($brands as $brand)

                <option value="{{ $brand->id }}"
                    {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                    {{ $brand->name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label>Ангилал</label>

        <select name="category_id" class="form-control">

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">
        <label>Model</label>

        <input type="text"
               name="model"
               class="form-control"
               value="{{ $product->model }}">
    </div>

    <div class="mb-3">
        <label>Нэр</label>

        <input type="text"
               name="name"
               class="form-control"
               value="{{ $product->name }}">
    </div>

    <div class="mb-3">
        <label>Тайлбар</label>

        <textarea name="description"
                  class="form-control"
                  rows="4">{{ $product->description }}</textarea>

    </div>

    <div class="mb-3">
        <label>Үнэ</label>

        <input type="number"
               name="price"
               class="form-control"
               value="{{ $product->price }}">
    </div>

    <div class="mb-3">
        <label>Үлдэгдэл</label>

        <input type="number"
               name="stock"
               class="form-control"
               value="{{ $product->stock }}">
    </div>

    @if($product->image)

        <div class="mb-3">

            <label>Одоогийн зураг</label>

            <br>

            <img src="{{ asset('storage/'.$product->image) }}"
                 width="150">

        </div>

    @endif

    <div class="mb-3">

        <label>Шинэ зураг</label>

        <input type="file"
               name="image"
               class="form-control">

    </div>

    <div class="mb-3">

        <label>Status</label>

        <select name="status"
                class="form-control">

            <option value="1"
                {{ $product->status ? 'selected' : '' }}>
                Идэвхтэй
            </option>

            <option value="0"
                {{ !$product->status ? 'selected' : '' }}>
                Идэвхгүй
            </option>

        </select>

    </div>

    <button class="btn btn-primary">
        Хадгалах
    </button>

</form>

@endsection