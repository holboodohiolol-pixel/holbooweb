@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card login-card">
            <div class="row g-0">

                <div class="col-md-5 left-panel">
                    <h1 class="fw-bold mb-3">HolbooWeb</h1>
                    <h3>И-мэйл баталгаажуулалт 📧</h3>
                    <p class="mt-3">
                        Бүртгэлээ баталгаажуулахын тулд имэйлээ шалгана уу.
                    </p>
                </div>

                <div class="col-md-7 right-panel">

                    <h3 class="fw-bold mb-4">Verify Email</h3>

                    @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success">
                        Шинэ баталгаажуулах линк илгээгдлээ.
                    </div>
                    @endif

                    <p class="mb-4">
                        Бид таны имэйл рүү баталгаажуулах линк илгээсэн.
                        Хэрэв ирээгүй бол дахин илгээж болно.
                    </p>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button class="btn btn-primary w-100 btn-login">
                            Resend Email
                        </button>
                    </form>

                    <hr>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-secondary w-100">
                            Log out
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection