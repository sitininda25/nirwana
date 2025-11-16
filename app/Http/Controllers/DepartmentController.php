<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function show($slug)
    {
        $departments = [
            'pplg' => [
                'nama' => 'PPLG',
                'logo' => 'images/jurusan/pplg.png',
                'deskripsi_singkat' => 'Pengembangan Perangkat Lunak dan Gim.',
                'deskripsi_lengkap' => 'Belajar membuat perangkat lunak dan gim dengan berbagai teknologi modern.',
                'keunggulan' => 'PPLG mempersiapkan siswa untuk menjadi pengembang perangkat lunak yang siap menghadapi tantangan teknologi masa depan.'
            ],
            'tjkt' => [
                'nama' => 'TJKT',
                'logo' => 'images/jurusan/tjkt.png',
                'deskripsi_singkat' => 'Teknik Jaringan Komputer dan Telekomunikasi.',
                'deskripsi_lengkap' => 'Belajar jaringan komputer, server, dan sistem telekomunikasi modern.',
                'keunggulan' => 'Membentuk siswa menjadi ahli jaringan dan teknisi handal di dunia IT.'
            ],
            'tkr' => [
                'nama' => 'TKR',
                'logo' => 'images/jurusan/to.png',
                'deskripsi_singkat' => 'Perawatan dan perbaikan kendaraan bermotor.',
                'deskripsi_lengkap' => 'Belajar mesin, sistem rem, dan perawatan kendaraan modern.',
                'keunggulan' => 'Menyiapkan siswa menjadi mekanik profesional dengan keterampilan industri otomotif.'
            ],
            'tflm' => [
                'nama' => 'TFLM',
                'logo' => 'images/jurusan/tflm.png',
                'deskripsi_singkat' => 'Teknik Fabrikasi Logam dan Manufaktur.',
                'deskripsi_lengkap' => 'Belajar pengelasan, permesinan, dan manufaktur logam.',
                'keunggulan' => 'Menyiapkan siswa menjadi tenaga ahli fabrikasi logam yang dibutuhkan industri manufaktur.'
            ],
        ];

        if (!isset($departments[$slug])) {
            abort(404);
        }

        $department = $departments[$slug];

        return view('jurusan.show', compact('department'));
    }
}
