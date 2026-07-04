@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="text-center mb-5">

        <img src="{{ asset($brand->logo) }}"
             width="180"
             class="mb-3">

        <h2>{{ $brand->name }}</h2>

    </div>

    <h4 class="mb-4">Бүтээгдэхүүний ангилал</h4>

    <div class="accordion" id="categoryAccordion">

        @foreach($brand->categories as $category)

            <div class="accordion-item">

                <h2 class="accordion-header" id="heading{{ $category->id }}">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse{{ $category->id }}"
                            aria-expanded="false">

                        {{ $category->name }}

                    </button>

                </h2>

                <div id="collapse{{ $category->id }}"
                     class="accordion-collapse collapse"
                     data-bs-parent="#categoryAccordion">

                    <div class="accordion-body">

                        Одоогоор бүтээгдэхүүн байхгүй.

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection