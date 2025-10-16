@extends('layouts.auth')

@section('title', 'تسجيل الدخول - Beach Bed')

@section('content')
<div class="login-box">
    <div class="loginbox">
        <div class="logo">
            <h3>Beach Bed</h3>
            <p>تسجيل الدخول إلى النظام</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <input class="form-control @error('email') is-invalid @enderror"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="البريد الإلكتروني"
                       autocomplete="email"
                       autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <input class="form-control @error('password') is-invalid @enderror"
                       type="password"
                       name="password"
                       required
                       placeholder="كلمة المرور"
                       autocomplete="current-password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-check">
                <input class="form-check-input"
                       type="checkbox"
                       name="remember"
                       id="remember"
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">
                    تذكرني
                </label>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary w-100">
                    تسجيل الدخول
                </button>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    نسيت كلمة المرور؟
                </a>
            @endif
        </form>
    </div>
</div>

</body>
</html>
