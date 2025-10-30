<!--View: Menentukan tampilan visual website, cara kerja => Tampilkan nama user, foto, dll di browser -->
{{-- resources/views/Beranda.blade.php --}}
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container mt-4">
    <!-- Header Profile -->
    <div class="row align-items-center mb-5">
        <div class="col-md-3 text-center">
            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                 style="width: 150px; height: 150px;">
                <span class="text-white fw-bold" style="font-size: 3rem;">A</span>
            </div>
        </div>
        <div class="col-md-9">
            <h1 class="display-5 fw-bold">{{ $dataDiri['nama'] }}</h1>
            <p class="lead text-muted">Full Stack Developer</p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                @foreach($dataDiri['skills'] as $skill)
                    <span class="badge bg-primary px-3 py-2">{{ $skill }}</span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Kolom Kiri: Informasi Pribadi -->
        <div class="col-md-6">
            <!-- Informasi Kontak -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Tempat Lahir</div>
                        <div class="col-8">{{ $dataDiri['tempat_lahir'] }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Tanggal Lahir</div>
                        <div class="col-8">{{ $dataDiri['tanggal_lahir'] }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Email</div>
                        <div class="col-8">
                            <a href="mailto:{{ $dataDiri['email'] }}" class="text-decoration-none">
                                {{ $dataDiri['email'] }}
                            </a>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4 fw-bold">Telepon</div>
                        <div class="col-8">{{ $dataDiri['telepon'] }}</div>
                    </div>
                    <div class="row">
                        <div class="col-4 fw-bold">Alamat</div>
                        <div class="col-8">{{ $dataDiri['alamat'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Pendidikan -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Pendidikan</h5>
                </div>
                <div class="card-body">
                    @foreach($dataDiri['pendidikan'] as $edu)
                    <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <h6 class="fw-bold mb-1">{{ $edu['institusi'] }}</h6>
                        <p class="mb-1 text-muted">{{ $edu['jurusan'] }}</p>
                        <div class="d-flex justify-content-between">
                            <small class="text-primary">{{ $edu['tahun'] }}</small>
                            @if(isset($edu['ipk']))
                                <small class="fw-bold">IPK: {{ $edu['ipk'] }}</small>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Sertifikasi -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-award me-2"></i>Sertifikasi</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        @foreach($dataDiri['sertifikasi'] as $sertif)
                        <li class="mb-3 pb-2 {{ !$loop->last ? 'border-bottom border-2' : '' }}">
                            <i class="fas fa-certificate text-warning me-2"></i>
                            {{ $sertif }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pengalaman Kerja -->
        <div class="col-md-6">
            <!-- Pengalaman Kerja -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-briefcase me-2"></i>Pengalaman Kerja</h5>
                </div>
                <div class="card-body">
                    @foreach($dataDiri['pengalaman'] as $pengalaman)
                    <div class="mb-4 pb-3 {{ !$loop->last ? 'border-bottom border-2' : '' }}">
                        <h6 class="fw-bold mb-1">{{ $pengalaman['posisi'] }}</h6>
                        <p class="mb-1 text-primary">{{ $pengalaman['perusahaan'] }}</p>
                        <p class="mb-2">
                            <small class="badge bg-secondary">{{ $pengalaman['tahun'] }}</small>
                        </p>
                        <p class="mb-0 text-muted">{{ $pengalaman['deskripsi'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Skills Chart -->
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Technical Skills</h5>
                </div>
                <div class="card-body">
                    @php
                        $skillLevels = [
                            'PHP' => 90,
                            'Laravel' => 85,
                            'JavaScript' => 80,
                            'Vue.js' => 75,
                            'MySQL' => 85,
                            'Bootstrap' => 90,
                            'Git' => 80,
                            'REST API' => 85
                        ];
                    @endphp
                    
                    @foreach($skillLevels as $skill => $level)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold">{{ $skill }}</span>
                            <span class="text-muted">{{ $level }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" 
                                 style="width: {{ $level }}%" 
                                 aria-valuenow="{{ $level }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 15px;
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
    font-weight: 600;
}

.progress {
    border-radius: 10px;
    background-color: #f0f0f0;
}

.progress-bar {
    border-radius: 10px;
    transition: width 0.5s ease-in-out;
}

.badge {
    font-size: 0.8rem;
    transition: all 0.2s ease;
}

.badge:hover {
    transform: scale(1.05);
}
</style>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection