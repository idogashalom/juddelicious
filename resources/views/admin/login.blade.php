<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Juddelicious</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body { background: #f8f9fa; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { max-width: 450px; width: 100%; }
        .logo-text { font-family: 'Playfair Display', serif; color: var(--primary-gold); font-size: 2.5rem; font-weight: 700; }
    </style>
</head>
<body>
    <div class="login-card p-4">
        <div class="card-premium p-5 text-center">
            <h1 class="logo-text mb-4">Juddelicious</h1>
            <h4 class="fw-bold mb-2">Welcome Back</h4>
            <p class="text-secondary mb-5">Admin Panel Access</p>

            <form action="{{ route('admin.login') }}" method="POST">
                @csrf
                <div class="mb-4 text-start">
                    <label class="form-label fw-semibold small">Email Address</label>
                    <input type="email" name="email" class="form-control p-3 border-0 bg-light" placeholder="admin@juddelicious.com" required>
                </div>
                <div class="mb-4 text-start">
                    <label class="form-label fw-semibold small">Password</label>
                    <input type="password" name="password" class="form-control p-3 border-0 bg-light" placeholder="••••••••" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-secondary" for="remember">Remember me</label>
                    </div>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger small py-2">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <button type="submit" class="btn btn-gold w-100 p-3 mb-3">Sign In</button>
                <p class="text-secondary small">Secure admin access restricted to authorized personnel only.</p>
            </form>
        </div>
    </div>
</body>
</html>
