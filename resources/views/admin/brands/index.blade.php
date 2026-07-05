@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Брэндүүд</h2>

    <a href="{{ route('brands.create') }}" class="btn btn-success">
        + Брэнд нэмэх
    </a>

</div>

<table class="table table-bordered table-hover">

    <thead class="table-dark">

        <tr>

            <th>ID</th>
            <th>Logo</th>
            <th>Нэр</th>
            <th>Үйлдэл</th>

        </tr>

    </thead>

    <tbody>

    @foreach($brands as $brand)

        <tr>

            <td>{{ $brand->id }}</td>

            <td width="120">

                <img src="{{ asset('storage/'.$brand->logo) }}"
     width="80">

            </td>

            <td>{{ $brand->name }}</td>

            <td>

                <a href="{{ route('brands.edit', $brand) }}"
   class="btn btn-warning btn-sm">
    Засах
</a>

                <form action="{{ route('brands.destroy', $brand) }}"
      method="POST"
      style="display:inline;">

    @csrf
    @method('DELETE')

    <button
        class="btn btn-danger btn-sm"
        onclick="return confirm('Энэ брэндийг устгахдаа итгэлтэй байна уу?')">

        Устгах

    </button>

</form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@endsection