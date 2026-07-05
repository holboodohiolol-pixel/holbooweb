@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="card login-card">
            <div class="row g-0">

                <!-- LEFT -->
                <div class="col-md-5 left-panel">
                    <h1 class="fw-bold mb-3">HolbooWeb</h1>

                    <h3>Бүртгүүлэх 🚀</h3>

                    <p class="mt-3">
                        Шинэ данс үүсгэж системд нэвтрээрэй.
                    </p>
                </div>

                <!-- RIGHT -->
                <div class="col-md-7 right-panel">

                    <h3 class="fw-bold mb-4">Register</h3>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name -->
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror" required autofocus>

                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" required>

                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" required>

                            @error('password')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm -->
                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button class="btn btn-primary w-100 btn-login">
                            Create Account
                        </button>
                    </form>

                    <hr>

                    <p class="text-center">
                        Already have an account?
                        <a href="{{ route('login') }}">Login</a>
                    </p>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection