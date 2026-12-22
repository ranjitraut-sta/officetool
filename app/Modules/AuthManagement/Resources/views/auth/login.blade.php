@extends('layouts.app')
@section('content')
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <div id="loginForm" class="form-panel">
        <h2 class="form-title mb-4">Log in to your account</h2>
        <p class="text-white mb-4 already-account">Don't have an account? <a href="{{ route('register') }}"
                class="form-switch-link" data-direction="right">Sign up</a></p>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <input type="text" name="name" class="form-control custom-input" id="loginEmail"
                    placeholder="User Name Or Email" value="{{ old('name') }}" autocomplete="name" autofocus>
                <span class="text-danger">
                    @error('name')
                        {{ $message }}
                    @enderror
                </span>
            </div>

            <div class="mb-3 password-input-container">
                <input type="password" name="password" class="form-control custom-input" id="loginPassword"
                    placeholder="Enter your password">
                <span class="password-toggle" data-target="loginPassword"><i class="fas fa-eye"></i></span>
                <span class="text-danger">
                    @error('password')
                        {{ $message }}
                    @enderror
                </span>
            </div>

            <div class="d-flex justify-content-end mb-4">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="terms-link form-switch-link"
                        data-direction="left">Forgot
                        password?</a>
                @endif
            </div>

            <div class="d-grid gap-2 mb-4">
                <button type="submit" class="btn btn-primary custom-btn">Log in</button>
            </div>

        </form>

    </div>
@endsection
