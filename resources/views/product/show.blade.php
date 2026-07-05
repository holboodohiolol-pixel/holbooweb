@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="row">

        <div class="col-md-6">
            <img src="{{ asset($product->image) }}" class="img-fluid rounded shadow-sm">
        </div>

        <!-- <div class="col-md-6">

            <h2>{{ $product->name }}</h2>

            <h4 class="text-primary mt-3">
                {{ number_format($product->price) }} ₮
            </h4> -->
        @foreach($products as $product)

        <div class="card p-3">

            <h3>{{ $product->name }}</h3>
            <p>{{ $product->price }}</p>

            <!-- 🔥 ЭНД CART BUTTON ОРНО -->
            <a href="{{ route('cart.add', $product->id) }}" class="btn btn-success">
                Сагсанд нэмэх
            </a>

        </div>

        @endforeach
        <p class="mt-4">
            {{ $product->description ?? 'Тайлбар байхгүй' }}
        </p>

    </div>

</div>

</div>

@endsection