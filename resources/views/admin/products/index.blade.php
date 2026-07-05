@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Бүтээгдэхүүнүүд</h2>

    <a href="{{ route('products.create') }}" class="btn btn-success">
        + Бүтээгдэхүүн нэмэх
    </a>

</div>
<!-- @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif -->

<!-- @if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif -->

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th>ID</th>
            <th>Зураг</th>
            <th>Brand</th>
            <th>Category</th>
            <th>Model</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Action</th>

        </tr>

    </thead>

    <tbody>

    @forelse($products as $product)

        <tr>

            <td>{{ $product->id }}</td>

            <td width="90">

                @if($product->image)

                    <img src="{{ asset('storage/'.$product->image) }}"
                         width="70">

                @endif

            </td>

            <td>{{ $product->brand->name }}</td>

            <td>{{ $product->category->name }}</td>

            <td>{{ $product->model }}</td>

            <td>{{ $product->name }}</td>

            <td>{{ number_format($product->price) }} ₮</td>

            <td>{{ $product->stock }}</td>

            <td>

                @if($product->status)

                    <span class="badge bg-success">Идэвхтэй</span>

                @else

                    <span class="badge bg-danger">Идэвхгүй</span>

                @endif

            </td>

            <td>

                <a href="{{ route('products.edit', $product->id) }}"
   class="btn btn-warning btn-sm">
    Засах
</a>
                <form action="{{ route('products.destroy', $product->id) }}"
      method="POST"
      class="d-inline">

    @csrf
    @method('DELETE')

    <button class="btn btn-danger btn-sm"
            onclick="return confirm('Энэ бүтээгдэхүүнийг устгах уу?')">

        Устгах

    </button>

</form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="10" class="text-center">

                Бүтээгдэхүүн байхгүй байна.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection