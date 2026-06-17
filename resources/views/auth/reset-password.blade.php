@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
<div class="login-card">
    <div class="login-header">
        <div class="logo"><i class="bi bi-shield-lock"></i></div>
        <h1>Reset Password</h1>
        <p>Buat password baru untuk akun Anda</p>
    </div>

    <div class="p-4">
        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}" class="mt-3">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="form-floating mb-3">
                <input type="email" class="form-control" id="email" name="email"
                       value="{{ old('email', $request->email) }}" placeholder="Email" required>
                <label for="email"><i class="bi bi-envelope me-2"></i>Email</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Password" required>
                <label for="password"><i class="bi bi-lock me-2"></i>Password Baru</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password_confirmation"
                       name="password_confirmation" placeholder="Konfirmasi" required>
                <label for="password_confirmation"><i class="bi bi-lock-fill me-2"></i>Konfirmasi Password</label>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="padding: 0.875rem;">
                <i class="bi bi-check-circle me-2"></i>Reset Password
            </button>
        </form>
    </div>
</div>
@endsection
