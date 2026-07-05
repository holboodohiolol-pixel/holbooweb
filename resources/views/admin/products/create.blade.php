@extends('layouts.admin')

@section('content')

<h2>Бүтээгдэхүүн нэмэх</h2>

<hr>

<form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label>Брэнд</label>

        <select name="brand_id" class="form-control">

            @foreach($brands as $brand)

                <option value="{{ $brand->id }}">
                    {{ $brand->name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Ангилал</label>

        <select name="category_id" class="form-control">

            @foreach($categories as $category)

                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Model</label>

        <input
            type="text"
            name="model"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Нэр</label>

        <input
            type="text"
            name="name"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Тайлбар</label>

        <textarea
            name="description"
            class="form-control"
            rows="4"></textarea>

    </div>

    <div class="mb-3">

        <label>Үнэ</label>

        <input
            type="number"
            name="price"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Үлдэгдэл</label>

        <input
            type="number"
            name="stock"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Зураг</label>

        <input
            type="file"
            name="image"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Status</label>

        <select
            name="status"
            class="form-control">

            <option value="1">Идэвхтэй</option>

            <option value="0">Идэвхгүй</option>

        </select>

    </div>

    <button class="btn btn-success">

        Хадгалах

    </button>

</form>

@endsection