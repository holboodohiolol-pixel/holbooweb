@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-9">

        <div class="card login-card">

            <div class="row g-0">

                <div class="col-md-5 left-panel">

                    <h1 class="fw-bold mb-3">
                        Сайн уу?
                    </h1>

                    <h3>Тавтай морил👋</h3>

                    <p class="mt-3">
                        Системд нэвтэрч бүтээгдэхүүнээ удирдаарай.
                    </p>

                </div>

                <div class="col-md-7 right-panel">

                    <h3 class="fw-bold mb-4">
                        Нэвтрэх
                    </h3>

                    @if(session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">

                        @csrf

                        <div class="mb-3">

                            <label>Email</label>

                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" required>

                            @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <div class="input-group">

                                <input id="password" type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" required>

                                <span class="input-group-text" onclick="togglePassword()">

                                    <i id="eye" class="bi bi-eye"></i>

                                </span>

                            </div>

                            @error('password')

                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>

                            @enderror

                        </div>

                        <div class="d-flex justify-content-between mb-4">

                            <div class="form-check">

                                <input class="form-check-input" type="checkbox" name="remember">

                                <label class="form-check-label">

                                    Remember me

                                </label>

                            </div>

                            <a href="{{ route('password.request') }}">

                                Forgot Password?

                            </a>

                        </div>

                        <button class="btn btn-primary w-100 btn-login">

                            <i class="bi bi-box-arrow-in-right"></i>

                            Sign In

                        </button>

                    </form>

                    <hr>

                    <p class="text-center">

                        Don't have an account?

                        <a href="{{ route('register') }}">

                            Register

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
function togglePassword() {

    let pass = document.getElementById("password");

    let eye = document.getElementById("eye");

    if (pass.type === "password") {

        pass.type = "text";

        eye.classList.replace("bi-eye", "bi-eye-slash");

    } else {

        pass.type = "password";

        eye.classList.replace("bi-eye-slash", "bi-eye");

    }

}
</script>

@endsection