<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
        public function index()
    {
        // Item ganjil (index genap: 0,2,4,6) tampil di kiri = teks
        // Item genap (index ganjil: 1,3,5) tampil di kanan = gambar
        $milestones = [
            [
                'type' => 'text',
                'color' => 'yellow',
                'year' => '2025',
                'title' => 'Awal mula',
                'description' => 'Grand opening booth pertama HEDIMSUM resmi hadir! Booth pertama kami buka dengan semangat penuh, menghadirkan dimsum segar berkualitas untuk semua kalangan.',
                'button' => 'Baru Bersejarah',
            ],
            [
                'type' => 'image',
                'image' => 'about-1.jpg',
                'title' => 'Foto 1',
            ],
            [
                'type' => 'text',
                'color' => 'red',
                'year' => '2025',
                'title' => 'Respons pelanggan',
                'description' => 'Ramai di hari pertama! Di luar ekspektasi, antrian panjang sudah menyambut sejak pembukaan. Bukti bahwa dimsum lezat selalu dicari.',
                'button' => 'Sold Out Perdana',
            ],
            [
                'type' => 'image',
                'image' => 'about-2.jpg',
                'title' => 'Foto 2',
            ],
            [
                'type' => 'text',
                'color' => 'yellow',
                'year' => '2025',
                'title' => 'Ekspansi menu',
                'description' => 'Menambah varian rasa baru berdasarkan masukan pelanggan setia.',
                'button' => 'Menu Baru',
            ],
            [
                'type' => 'image',
                'image' => 'about-3.jpg',
                'title' => 'Foto 3',
            ],
            [
                'type' => 'text',
                'color' => 'red',
                'year' => '2026',
                'title' => 'Buka cabang',
                'description' => 'HEDIMSUM resmi membuka cabang kedua untuk menjangkau lebih banyak pelanggan.',
                'button' => 'Cabang Baru',
            ],
        ];

        return view('about', compact('milestones'));
    }
}
