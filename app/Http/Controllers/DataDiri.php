<?php
//Controller: Mengatur logika dan data website, contoh kerja => Ambil data user, proses, kirim ke view.
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class DataDiri extends Controller
{
    public function index()
    {
        $dataDiri = [
            'nama' => 'Angga',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '15 Mei 1996',
            'email' => 'angga@example.com',
            'telepon' => '+62 812-3456-7890',
            'alamat' => 'Jl. Contoh Alamat No. 123, Jakarta Selatan',
            'pendidikan' => [
                [
                    'institusi' => 'Universitas Contoh',
                    'jurusan' => 'Teknik Informatika',
                    'tahun' => '2015-2019',
                    'ipk' => '3.75'
                ],
                [
                    'institusi' => 'SMA Negeri 1 Contoh',
                    'jurusan' => 'IPA',
                    'tahun' => '2012-2015'
                ]
            ],
            'pengalaman' => [
                [
                    'posisi' => 'Web Developer',
                    'perusahaan' => 'PT. Teknologi Indonesia',
                    'tahun' => '2020-Sekarang',
                    'deskripsi' => 'Mengembangkan aplikasi web menggunakan Laravel dan Vue.js'
                ],
                [
                    'posisi' => 'Junior Programmer',
                    'perusahaan' => 'CV. Digital Solution',
                    'tahun' => '2019-2020',
                    'deskripsi' => 'Membuat dan maintenance website company profile'
                ]
            ],
            'skills' => [
                'PHP', 'Laravel', 'JavaScript', 'Vue.js', 'MySQL', 'Bootstrap', 'Git', 'REST API'
            ],
            'sertifikasi' => [
                'Laravel Certified Developer (2023)',
                'AWS Cloud Practitioner (2022)',
                'Google Mobile Web Specialist (2021)'
            ]
        ];

        return view('DataDiri', compact('dataDiri'));
    }
}
