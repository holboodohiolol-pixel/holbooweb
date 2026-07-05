@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Ангиллууд</h2>

    <a href="{{ route('categories.create') }}" class="btn btn-success">
        + Ангилал нэмэх
    </a>

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-hover">

    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Брэнд</th>
            <th>Ангиллын нэр</th>
            <th width="180">Үйлдэл</th>
        </tr>
    </thead>

    <tbody>

    @forelse($categories as $category)

        <tr>

            <td>{{ $category->id }}</td>

            <td>{{ $category->brand->name }}</td>

            <td>{{ $category->name }}</td>

            <td>

                <a href="{{ route('categories.edit',$category) }}"
                   class="btn btn-warning btn-sm">
                    Засах
                </a>

                <form action="{{ route('categories.destroy',$category) }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Устгах уу?')">

                        Устгах

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="4" class="text-center">
                Ангилал байхгүй байна.
            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection