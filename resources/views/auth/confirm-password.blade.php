@extends('layouts.guest')

@section('title', 'Konfirmasi Password')

@section('content')
<div class="login-card">
    <div class="login-header">
        <div class="logo"><i class="bi bi-shield-check"></i></div>
        <h1>Konfirmasi Password</h1>
        <p>Masukkan password untuk melanjutkan</p>
    </div>

    <div class="p-4">
        @if($errors->any())
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.confirm') }}" class="mt-3">
            @csrf
            <div class="form-floating mb-3">
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Password" required>
                <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="padding: 0.875rem;">
                <i class="bi bi-check-circle me-2"></i>Konfirmasi
            </button>
        </form>
    </div>
</div>
@endsection
