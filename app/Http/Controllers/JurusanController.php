<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function show($slug)
    {
        $departments = [
            'pplg' => [
                'nama' => 'PPLG',
                'deskripsi_singkat' => 'Jurusan yang fokus pada pengembangan aplikasi dan game.',
                'deskripsi_lengkap' => 'Jurusan ini mempelajari pembuatan aplikasi berbasis web, mobile, dan gim dengan menggunakan bahasa pemrograman modern.',
                'keunggulan' => 'Lulusan siap kerja di bidang IT, developer, atau wirausaha teknologi.',
                'logo' => 'images/pplg.jpeg'
            ],
            'tjkt' => [
                'nama' => 'TJKT',
                'deskripsi_singkat' => 'Jurusan yang mempelajari jaringan komputer dan sistem komunikasi data.',
                'deskripsi_lengkap' => 'Siswa akan belajar merancang, mengonfigurasi, dan mengelola jaringan komputer serta perangkat telekomunikasi.',
                'keunggulan' => 'Lulusan mampu bekerja sebagai network engineer atau teknisi jaringan profesional.',
                'logo' => 'images/tjkt.jpeg'
            ],
            'to' => [
                'nama' => 'TO',
                'deskripsi_singkat' => 'Jurusan yang mempelajari sistem kendaraan bermotor.',
                'deskripsi_lengkap' => 'Jurusan ini membekali siswa dengan keterampilan merawat dan memperbaiki kendaraan bermotor.',
                'keunggulan' => 'Lulusan mampu menjadi mekanik handal atau membuka bengkel sendiri.',
                'logo' => 'images/to.png'
            ],
            'tpfl' => [
                'nama' => 'TP',
                'deskripsi_singkat' => 'Jurusan yang fokus pada teknik pengelasan logam.',
                'deskripsi_lengkap' => 'Mempelajari berbagai jenis teknik pengelasan, fabrikasi, dan manufaktur logam.',
                'keunggulan' => 'Lulusan mampu bekerja di bidang konstruksi, manufaktur, dan industri berat.',
                'logo' => 'images/tpfl.jpeg'
            ],
        ];

        if (!array_key_exists($slug, $departments)) {
            abort(404);
        }

        return view('jurusan.show', ['department' => $departments[$slug]]);
    }
}
