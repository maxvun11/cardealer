@extends('layouts.app')

@section('title', 'Login Page')

@section('content')
    <div class="container" id="booking-container">
        <h1>Login</h1>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Email address:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember Me</label>
            </div>
            <button id="login-button" type="submit" data-lockout="{{ session('lockout', 0) }}">Login</button>
        </form>
        <a href="{{ route('register') }}" class="btn btn-link mt-3">New user? Sign up</a>
    </div>
@endsection

@section('scripts')
    <script>
        const button = document.getElementById('login-button');
        let seconds = Number(button.dataset.lockout);

        if (seconds > 0) {
            button.disabled = true;
            const timer = setInterval(() => {
                seconds--;
                button.textContent = seconds > 0 ? `Login (${seconds}s)` : 'Login';
                if (seconds <= 0) {
                    clearInterval(timer);
                    button.disabled = false;
                }
            }, 1000);
        }
    </script>
@endsection
