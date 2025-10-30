<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
        .navbar-biru {
            background: #007bff !important;
        }
        .navbar-brand, .navbar-nav .nav-link {
            color: white !important;
        }
        .btn-outline-light:hover {
            background-color: rgba(255,255,255,0.1);
        }
        .dropdown-menu {
            background: #fff;
            border: 1px solid #dee2e6;
        }
        .dropdown-item {
            color: #333;
        }
        .dropdown-item:hover {
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <!-- PERBAIKI: Ganti bg-dark dengan navbar-biru -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-biru">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <strong>Admin Panel</strong>
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name ?? 'Admin' }}
                        </a>
                        <ul class='dropdown-menu'>
                            <li>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Selamat Datang di Dashboard Admin</h3>
                    </div>
                    <div class="card-body">
                        <p class="lead">Ini adalah halaman utama admin.</p>
                        <p><strong>Admin:</strong> {{ Auth::user()->name ?? 'Administrator' }}</p>
                        <p><strong>Email:</strong> {{ Auth::user()->email ?? 'N/A' }}</p>

                        <!-- Stats Cards -->
                        <div class="row mt-4">
                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-success">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Users</h5>
                                        <p class="card-text">Manage Users</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-info">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Content</h5>
                                        <p class="card-text">Manage Content</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-warning">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Settings</h5>
                                        <p class="card-text">System Settings</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-danger">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">Reports</h5>
                                        <p class="card-text">View Reports</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
