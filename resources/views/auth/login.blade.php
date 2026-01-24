@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-image">
        <div class="overlay">
            <h1>Hello Friend</h1>
            <p>To keep connected with us please login with your information</p>
            <a href="{{ route('register') }}" class="btn-transparent">SIGN UP</a>
        </div>
    </div>
    
    <div class="auth-form">
        <div class="form-header">
            <span class="brand">Event <span class="brand-highlight">Planner</span></span>
            <h2>Sign In to Event Planner</h2>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">YOUR EMAIL</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required autocomplete="email" 
                       placeholder="Enter your email" autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">PASSWORD</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" required autocomplete="current-password" 
                       placeholder="Enter your password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group-row">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" 
                           id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a class="forgot-password" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-primary">Sign In</button>
        </form>
    </div>
</div>
@endsection