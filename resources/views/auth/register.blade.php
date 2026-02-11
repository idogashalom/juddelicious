@extends('layouts.app')

@section('content')
<section class="py-5 my-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card-premium p-5 text-center shadow-lg border-0">
                    <h2 class="fw-bold mb-2">Create Account</h2>
                    <p class="text-secondary mb-5">Join the premium Juddelicious community.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger small py-2 mb-4 text-start">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('register') }}" method="POST" class="text-start">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-secondary">Full Name</label>
                                <input type="text" name="name" class="form-control p-3 border-0 bg-light" placeholder="John Doe" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small text-secondary">Email Address</label>
                                <input type="email" name="email" class="form-control p-3 border-0 bg-light" placeholder="john@example.com" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold small text-secondary">Password</label>
                                <input type="password" name="password" class="form-control p-3 border-0 bg-light" placeholder="••••••••" required>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="form-label fw-bold small text-secondary">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control p-3 border-0 bg-light" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" required checked>
                            <label class="form-check-label small text-secondary" for="terms">
                                I agree to the <a href="#" class="text-gold fw-bold text-decoration-none">Terms of Service</a> and <a href="#" class="text-gold fw-bold text-decoration-none">Privacy Policy</a>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-3 fw-bold shadow-sm">Create Account</button>
                    </form>
                    
                    <div class="mt-5 pt-4 border-top">
                        <p class="text-secondary small">Already have an account? <a href="{{ route('login') }}" class="text-gold fw-bold text-decoration-none">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
