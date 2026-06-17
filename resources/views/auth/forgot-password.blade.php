@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')
<div class="login-card">
    <div class="login-header">
        <div class="logo"><i class="bi bi-key"></i></div>
        <h1>Lupa Password</h1>
        <p>Masukkan email Anda untuk reset password</p>
    </div>

    <div class="p-4">
        @if(session('status'))
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>{{ session('status') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-3">
            @csrf
            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" name="email"
                       value="{{ old('email') }}" placeholder="Email" required autofocus>
                <label for="email"><i class="bi bi-envelope me-2"></i>Email</label>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="padding: 0.875rem;">
                <i class="bi bi-send me-2"></i>Kirim Link Reset
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none" style="color: var(--primary);">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Login
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
