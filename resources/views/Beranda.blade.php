{{-- resources/views/Beranda.blade.php --}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container mt-4">
    <div class="row align-items-center min-vh-80">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold">Hai, Saya <span class="text-primary">{{ $nama }}</span></h1>
            <p class="lead mt-3">{{ $status }}</p>
            <p>{{ $universitas }}</p>
            <div class="mt-4">
                @foreach($skills as $skill)
                    <span class="badge bg-primary me-2 mb-2">{{ $skill }}</span>
                @endforeach
            </div>
        </div>
        <div class="col-md-6 text-center">
            <div class="card shadow-sm p-4">
                <div style="font-size: 80px;">👨‍💻</div>
                <h5 class="mt-3">IT Student</h5>
                <p class="text-muted">{{ $deskripsi }}</p>
            </div>
        </div>
    </div>

    <!-- Quick Info -->
    <div class="row mt-5">
        @foreach($info_boxes as $box)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm p-4 text-center h-100">
                <h5>{{ $box['icon'] }} {{ $box['title'] }}</h5>
                <p class="mb-1">{{ $box['subtitle'] }}</p>
                <small class="text-muted">{{ $box['detail'] }}</small>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
.min-vh-75 {
    min-height: 75vh;
}

.hover-shadow {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.badge {
    font-weight: 500;
    font-size: 0.85rem;
}
</style>
@endsection

