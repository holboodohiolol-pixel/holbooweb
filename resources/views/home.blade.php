@extends('layouts.app')

@section('content')


<div class="container py-5">
<section class="hero">
    <div class="container">
        <div class="row align-items-center">

            <!-- Зүүн тал -->
            <div class="col-md-6">
                <h1 class="display-4 fw-bold">
                    Аюулгүй Байдлын
                    <span class="text-primary">
                        Шилдэг Шийдлүүдийг НЭГ ДОР
                    </span>
                </h1>

                <p class="lead mt-4">
                    Hikvision, Dahua, Bosch зэрэг дэлхийн шилдэг
                    брэндүүдийн бүтээгдэхүүнийг нэг дороос.
                </p>

                <a href="#products" class="btn btn-primary btn-lg mt-3">
                    Бүтээгдэхүүн үзэх
                </a>

                <a href="#" class="btn btn-outline-primary btn-lg mt-3 ms-2">
                    Холбоо барих
                </a>
            </div>

            <!-- Баруун тал -->
            <div class="col-md-6 text-center">
                <img src="{{ asset('images/hero-camera.png') }}"
                     class="img-fluid"
                     style="max-width:450px;">
            </div>

        </div>
    </div>
</section>

    <section id="brands" class="py-20">

<div class="max-w-7xl mx-auto">

    <h2 class="text-4xl font-bold mb-10 text-center">
        Брэндүүд
    </h2>

    <!-- cards -->

</div>

</section>

    <div class="row">


@foreach($brands as $brand)

<div class="col-lg-2 col-md-4 col-6 mb-4">
    <a href="{{ route('brand.show', $brand->id) }}" class="text-decoration-none">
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

    <!-- </div>

    <div class="text-center">

        <a href="/brands"
           class="btn btn-outline-secondary">

            Бүх брэндүүдийг харах

        </a>

    </div>

</div> -->

@endsection