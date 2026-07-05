@extends('layouts.admin')

@section('content')

<h2>Шинэ Брэнд нэмэх</h2>

<hr>

<form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div class="mb-3">
        <label class="form-label">Брэндийн нэр</label>

        <input
            type="text"
            name="name"
            class="form-control"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Logo</label>

        <input
            type="file"
            name="logo"
            class="form-control">
    </div>

    <button class="btn btn-success">
        Хадгалах
    </button>

    <a href="{{ route('brands.index') }}"
       class="btn btn-secondary">

       Буцах

    </a>

</form>

@endsection