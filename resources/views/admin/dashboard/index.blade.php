@extends('layouts.admin')

@section('content')

<h2>Админ самбар</h2>

<hr>
<a href="{{ route('products.index') }}" class="btn btn-dark">
    Бүтээгдэхүүн
</a>

<a href="{{ route('brands.index') }}" class="btn btn-primary">
    Брэндүүд
</a>

<a href="{{ route('categories.index') }}" class="btn btn-success">
    Ангиллууд
</a>

@endsection