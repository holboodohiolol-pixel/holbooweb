@extends('layouts.admin')

@section('content')

<h2>Ангилал нэмэх</h2>

<hr>

<form action="{{ route('categories.store') }}" method="POST">

    @csrf

    <div class="mb-3">

        <label class="form-label">Брэнд</label>

        <select name="brand_id" class="form-select" required>

            <option value="">-- Брэнд сонгох --</option>

            @foreach($brands as $brand)

                <option value="{{ $brand->id }}">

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
            class="form-control"
            required>

    </div>

    <button class="btn btn-success">

        Хадгалах

    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">

        Буцах

    </a>

</form>

@endsection