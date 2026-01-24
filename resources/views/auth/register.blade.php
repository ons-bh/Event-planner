@extends('layouts.app')

@section('content')
<div class="auth-container">
<div class="auth-image signup-bg">
        <div class="overlay">
            <h1>Welcome<br>back</h1>
            <p>To keep connected with us provide us with your information</p>
            <a href="{{ route('login') }}" class="btn-transparent">SIGN IN</a>
        </div>
    </div>
    
    <div class="auth-form">
        <div class="form-header">
            <span class="brand">Event <span class="brand-highlight">Planner</span></span>
            <h2>Sign Up to Event Planner</h2>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">YOUR NAME</label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                       name="name" value="{{ old('name') }}" required autocomplete="name" 
                       placeholder="Enter your name" autofocus>
                @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">YOUR EMAIL</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required autocomplete="email" 
                       placeholder="Enter your email">
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">PASSWORD</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" required autocomplete="new-password" 
                       placeholder="Enter your password">
                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm">CONFIRM PASSWORD</label>
                <input id="password-confirm" type="password" class="form-control" 
                       name="password_confirmation" required autocomplete="new-password" 
                       placeholder="Enter your password">
            </div>

            <button type="submit" class="btn-primary">Sign Up</button>
        </form>
    </div>
</div>
@endsection