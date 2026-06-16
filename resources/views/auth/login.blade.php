@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="login-card">
    <div class="login-header">
        <div class="logo">
            <i class="bi bi-archive"></i>
        </div>
        <h1>SIMFONI</h1>
        <p>Sistem Informasi Monitoring dan Evaluasi<br>Kearsipan Daerah</p>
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

        <form method="POST" action="{{ route('login') }}" class="mt-3">
            @csrf

            <div class="form-floating mb-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}"
                       placeholder="nama@email.com" required autofocus>
                <label for="email"><i class="bi bi-person-circle me-2"></i>Email</label>
            </div>

            <div class="form-floating mb-3 position-relative">
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password"
                       placeholder="Password" required>
                <label for="password"><i class="bi bi-lock-fill me-2"></i>Password</label>
                <button type="button" class="password-toggle" onclick="togglePassword()">
                    <i class="bi bi-eye" id="toggleIcon"></i>
                </button>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember" style="font-size: 0.9rem;">
                        Ingat saya
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="padding: 0.875rem;">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>
    </div>

    <div class="login-footer">
        <p class="text-muted mb-0" style="font-size: 0.85rem;">
            &copy; {{ date('Y') }} Dinas Perpustakaan dan Kearsipan<br>
            Kabupaten Hulu Sungai Selatan
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
@endpush
