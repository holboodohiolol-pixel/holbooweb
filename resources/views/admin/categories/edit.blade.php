@extends('layouts.admin')

@section('content')

<h2>Ангилал засах</h2>

<hr>

<form action="{{ route('categories.update', $category) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">

        <label class="form-label">Брэнд</label>

        <select name="brand_id" class="form-select">

            @foreach($brands as $brand)

                <option value="{{ $brand->id }}"
                    {{ $category->brand_id == $brand->id ? 'selected' : '' }}>

                    {{ $brand->name }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label class="form-label">Ангиллын нэр</label>

        <input
            type="text"
            name="name"
            value="{{ old('name', $category->name) }}"
            class="form-control">

    </div>

    <button class="btn btn-primary">

        Хадгалах

    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">

        Буцах

    </a>

</form>

@endsection