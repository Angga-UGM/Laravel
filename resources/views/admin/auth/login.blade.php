<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>LOGIN ADMIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #000000; /* PERBAIKI: #00000 -> #000000 */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
        }
        .login-container {
            width: 100%;
            max-width: 400px;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background: #1a1a1a;
        }
        .card-body {
            padding: 2rem;
        }
        .card-title {
            color: #ffffff !important;
            font-weight: 600;
        }
        .form-label {
            color: #ffffff;
            font-weight: 500;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #333;
            background: #2a2a2a;
            color: #ffffff !important; /* TAMBAHKAN !important */
        }
        .form-control::placeholder {
            color: #cccccc !important;
        }
        .form-control:focus {
            border-color: #007bff;
            background: #2a2a2a; /* PERBAIKI: tambahkan # */
            color: #ffffff !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .form-check-label {
            color: #ffffff;
        }
        .btn-primary {
            background: #007bff;
            border: none;
            padding: 12px;
            font-weight: 500;
            border-radius: 8px;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .alert-danger {
            background: #dc3545;
            border: none;
            color: white;
            border-radius: 8px;
        }
        /* PERBAIKI: Warna untuk checkbox */
        .form-check-input {
            background-color: #2a2a2a;
            border: 1px solid #555;
        }
        .form-check-input:checked {
            background-color: #007bff;
            border-color: #007bff;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card shadow-lg">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Admin Login</h3>

                @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first('email') }}
                </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required placeholder="Enter your email">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">
                            Remember Me
                        </label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
