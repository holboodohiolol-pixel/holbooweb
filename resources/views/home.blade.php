@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold mb-4">
        Брэндүүд
    </h2>

    <div class="row">

@foreach($brands as $brand)

<div class="col-lg-2 col-md-4 col-6 mb-4">
    <a href="/brand/{{ $brand->id }}" class="text-decoration-none">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center">
                <img src="{{ asset($brand->logo) }}"
                     class="img-fluid"
                     style="max-height:80px">
            </div>
        </div>
    </a>
</div>

@endforeach

    </div>

    <div class="text-center">

        <a href="/brands"
           class="btn btn-outline-secondary">

            Бүх брэндүүдийг харах

        </a>

    </div>

</div>

@endsection