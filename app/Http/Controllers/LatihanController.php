<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    /**
     * Method untuk menampilkan halaman latihan
     * Data mata kuliah dikirim dari controller ke view
     * @logika Konsep passing data dipelajari dengan bantuan DeepSeek
     */
    public function index()
    {
        // Data mata kuliah yang akan dikirim ke view
        $mataKuliah = [
            [
                'kode' => 'MDK-04001',
                'nama' => 'Pemrograman Web Lanjut'
            ],
            [
                'kode' => 'MDK-0402',
                'nama' => 'Interaksi Manusia dan Komputer'
            ],
            [
                'kode' => 'SDK-0403',
                'nama' => 'Manajemen Proyek Sistem Informasi'
            ],
            [
                'kode' => 'MDK-0404',
                'nama' => 'Data Mining'
            ],
            [
                'kode' => 'MDK-0406',
                'nama' => 'Business Digital'
            ]
        ];
        
        // Mengirim data ke view
        return view('welcome_mahasiswa', [
            'nama' => 'Mahasiswa STMIK IKMI',
            'mataKuliah' => $mataKuliah
        ]);
    }
}