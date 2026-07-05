@extends('layouts.auth')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card login-card">
            <div class="row g-0">

                <div class="col-md-5 left-panel">
                    <h1 class="fw-bold mb-3">HolbooWeb</h1>
                    <h3>Нууц үг сэргээх 🔒</h3>
                    <p class="mt-3">
                        Шинэ нууц үгээ оруулж дансаа сэргээнэ үү.
                    </p>
                </div>

                <div class="col-md-7 right-panel">

                    <h3 class="fw-bold mb-4">Reset Password</h3>

                    <form method="POST" action="{{ route('password.store') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $request->route('token') }}">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $request->email) }}"
                                class="form-control @error('email') is-invalid @enderror" required>

                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>New Password</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" required>

                            @error('password')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button class="btn btn-primary w-100 btn-login">
                            Reset Password
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection