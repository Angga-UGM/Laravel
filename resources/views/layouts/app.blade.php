<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
</head>
<body>
    @include('layouts.Header')

    <main class="container my-5">
        @yield('content')
    </main>

    @include('layouts.Footer')

    <!-- TAMBAHKAN BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
