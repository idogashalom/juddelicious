@extends('layouts.app')

@section('content')
<section class="py-5 my-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card-premium p-5 text-center shadow-lg border-0">
                    <h2 class="fw-bold mb-2">Forgot Password</h2>
                    <p class="text-secondary mb-5">Enter your email to receive reset instructions.</p>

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
                    
                    <form action="{{ route('password.email') }}" method="POST" class="text-start">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Email Address</label>
                            <input type="email" name="email" class="form-control p-3 border-0 bg-light" placeholder="john@example.com" value="{{ old('email') }}" required>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold shadow-sm">Send Reset Link</button>
                    </form>
                    
                    <div class="mt-5 pt-4 border-top">
                        <p class="text-secondary small">Remember your password? <a href="{{ route('login') }}" class="text-gold fw-bold text-decoration-none">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
