@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
    <section class="py-5 bg-light min-vh-100">
        <div class="container">
            <div class="row g-4">
                <!-- Sidebar -->
                <div class="col-lg-3">
                    <div class="card-premium p-4 border-0 shadow-sm text-center">
                        <div class="mb-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=FFD700&color=000"
                                class="rounded-circle mb-3 border border-4 border-white shadow-sm" width="100">
                            <h5 class="fw-bold mb-0">{{ Auth::user()->name }}</h5>
                            <p class="text-secondary small">Member since {{ Auth::user()->created_at->format('Y') }}</p>
                        </div>

                        <div class="nav flex-column nav-pills gap-2 text-start">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link {{ request()->routeIs('dashboard') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                                <i class="fas fa-th-large me-2"></i> Overview
                            </a>
                            <a href="{{ route('dashboard.orders') }}"
                                class="nav-link {{ request()->routeIs('dashboard.orders') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                                <i class="fas fa-shopping-bag me-2"></i> My Orders
                            </a>
                            <a href="{{ route('dashboard.profile') }}"
                                class="nav-link {{ request()->routeIs('dashboard.profile') ? 'bg-gold text-dark' : 'text-secondary' }} fw-bold p-3 rounded-3">
                                <i class="fas fa-user-cog me-2"></i> Profile Settings
                            </a>
                            <hr class="my-3">
                            <a href="#" class="nav-link text-danger fw-bold p-3 rounded-3">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">
                    <div class="card-premium p-5 border-0 shadow-sm rounded-4">
                        <h3 class="fw-bold mb-5">Profile Settings</h3>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm"
                                role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('dashboard.profile.update') }}" method="POST">
                            @csrf
                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">Full Name</label>
                                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                        class="form-control p-3 border-0 bg-light @error('name') is-invalid @enderror">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">Email Address</label>
                                    <input type="email" value="{{ Auth::user()->email }}"
                                        class="form-control p-3 border-0 bg-light" disabled>
                                </div>

                            </div>

                            <hr class="my-5">

                            <h5 class="fw-bold mb-4">Security Settings</h5>
                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">Current Password</label>
                                    <input type="password" name="current_password" placeholder="••••••••"
                                        class="form-control p-3 border-0 bg-light @error('current_password') is-invalid @enderror">
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-secondary">New Password</label>
                                    <input type="password" name="new_password" placeholder="••••••••"
                                        class="form-control p-3 border-0 bg-light @error('new_password') is-invalid @enderror">
                                    @error('new_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-gold px-5 py-3 fw-bold shadow-sm">Save All
                                    Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
