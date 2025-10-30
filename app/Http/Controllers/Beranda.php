<?php
//Controller: Mengatur logika dan data website, contoh kerja => Ambil data user, proses, kirim ke view.
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class Beranda extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Beranda',
            'nama' => 'Angga',
            'nama_lengkap' => 'Muhammad Angga Bayu Permana',
            'status' => 'Mahasiswa Pendidikan Sistem & Teknologi Informasi',
            'universitas' => 'Univesitas Sains Al-Quran',
            'deskripsi' => 'Passionate about technology and programming',
            'skills' => ['Laravel', 'PHP', 'Networking', 'HTML/CSS'],
            'info_boxes' => [
                [
                    'icon' => '🎓',
                    'title' => 'Pendidikan',
                    'subtitle' => 'UNSIQ WONOSOBO',
                    'detail' => 'S1 Pendidikan Teknik Informatika'
                ],
                [
                    'icon' => '📍',
                    'title' => 'Lokasi',
                    'subtitle' => 'Wonosobo, Indonesia',
                    'detail' => 'Asal & Domisili'
                ],
                [
                    'icon' => '⚡',
                    'title' => 'Minat',
                    'subtitle' => 'Web Development',
                    'detail' => 'Network Engineering'
                ]
            ]
        ];
        return view('Beranda', $data);
    }
}
