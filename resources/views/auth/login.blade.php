@extends('layouts.app')

@section('content')
<section class="py-5 my-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card-premium p-5 text-center shadow-lg border-0">
                    <h2 class="fw-bold mb-2">Welcome Back</h2>
                    <p class="text-secondary mb-5">Login to your account to continue ordering.</p>

                    @if (session('success'))
                        <div class="alert alert-success small py-2 mb-4 text-start">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small py-2 mb-4 text-start">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('login') }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control p-3 border-0 bg-light" placeholder="john@example.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Password</label>
                            <input type="password" name="password" class="form-control p-3 border-0 bg-light" placeholder="••••••••" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-secondary" for="remember">Remember me</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="small text-gold text-decoration-none fw-bold">Forgot password?</a>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold shadow-sm">Sign In</button>
                    </form>
                    
                    <div class="mt-5 pt-4 border-top">
                        <p class="text-secondary small">Don't have an account? <a href="{{ route('register') }}" class="text-gold fw-bold text-decoration-none">Create one</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
