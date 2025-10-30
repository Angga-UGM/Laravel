{{-- resources/views/Aktivitas/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Daftar Aktivitas')

@section('content')
    <div class="container mt-5 mb-5">
        <h2>Daftar Aktivitas</h2>

        <a href="{{ route('Aktivitas.create') }}" class="btn btn-primary mb-3">
            + Tambah Aktivitas
        </a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered mt-3" border=1>
            <thead>
                <tr>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $item)
                <tr>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ date('d-m-y', strtotime($item->tanggal)) }}</td>
                    <td>
                        <span class="badge {{ $item->status ? 'bg-success' : 'bg-warning' }}">
                            {{ $item->status ? 'Selesai' : 'Belum Selesai' }}
                        </span>
                    </td>
                    <td>
                        <!-- SOLUSI: Gunakan inline style untuk memastikan sejajar -->
                        <div style="display: inline-block; white-space: nowrap;">
                            <a href="{{ route('Aktivitas.show', $item->id) }}" class="btn btn-info btn-sm" style="margin-right: 5px;">Lihat</a>
                            <a href="{{ route('Aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm" style="margin-right: 5px;">Edit</a>
                            <form action="{{ route('Aktivitas.destroy', $item->id) }}" method="POST" style="display: inline-block; margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
