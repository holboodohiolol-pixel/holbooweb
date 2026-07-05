@extends('layouts.admin')

@section('content')

<h2>Брэнд засах</h2>

<hr>

<form action="{{ route('brands.update', $brand) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Брэндийн нэр</label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ old('name', $brand->name) }}"
            required>
    </div>

    <div class="mb-3">

        <label class="form-label">Одоогийн Logo</label>

        <br>

        @if($brand->logo)
            <img src="{{ asset('storage/'.$brand->logo) }}"
                 width="120"
                 class="mb-2">
        @endif

    </div>

    <div class="mb-3">

        <label class="form-label">Шинэ Logo</label>

        <input
            type="file"
            name="logo"
            class="form-control">

    </div>

    <button class="btn btn-primary">
        Хадгалах
    </button>

    <a href="{{ route('brands.index') }}"
       class="btn btn-secondary">

        Буцах

    </a>

</form>

@endsection