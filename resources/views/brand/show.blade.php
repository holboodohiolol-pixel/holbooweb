@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="text-center mb-5">

        <img src="{{ asset($brand->logo) }}" width="180" class="mb-3">

        <h2>{{ $brand->name }}</h2>

    </div>

    <h4 class="mb-4">Бүтээгдэхүүний ангилал</h4>

    <div class="accordion" id="categoryAccordion">

        @foreach($brand->categories as $category)

        <div class="accordion-item">

            <h2 class="accordion-header" id="heading{{ $category->id }}">

                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse{{ $category->id }}" aria-expanded="false">

                    {{ $category->name }}

                </button>

            </h2>

            <div id="collapse{{ $category->id }}" class="accordion-collapse collapse"
                data-bs-parent="#categoryAccordion">

                <div class="accordion-body">

                    <div class="row">

                        @forelse($category->products as $product)

                        <div class="col-md-4 mb-3">

                            <div class="card h-100 shadow-sm border-0">

                                <img src="{{ asset($product->image) }}" class="card-img-top"
                                    style="height:200px; object-fit:cover;">

                                <div class="card-body">

                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="text-decoration-none text-dark">
                                        <h5>{{ $product->name }}</h5>
                                    </a>

                                    <p>Үнэ: {{ number_format($product->price) }} ₮</p>
                                    <a href="{{ route('cart.add', $product->id) }}" class="btn btn-success btn-sm mt-2">
                                        🛒 Сагсанд нэмэх
                                    </a>

                                </div>

                            </div>

                        </div>

                        @empty

                        <p>Бүтээгдэхүүн байхгүй.</p>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection