<body>
<!--View: Menentukan tampilan visual website, cara kerja => Tampilkan nama user, foto, dll di browser -->
    @extends('layouts.app')

    @section('title', 'Kontak')

    @section('content')
    <div class="container mt-5 mb-5">
        <h2>Kontak</h2>
        <form action="{{ route('Kontak.kirim') }}" method="POST">
            @csrf
            <div class="mb-6">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama lengkap">
            </div>
            <div class="mb-6">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Masukkan email">
            </div>
            <div class="mb-6">
                <label for="no_hp" class="form-label">No_Hp</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan nomor Hp">
            </div>
           <div class="mb-6">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea class="form-control" id="pesan" name="pesan" rows="8" placeholder="Masukkan pesan Anda di sini..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
    </div>

    @endsection
</body>
