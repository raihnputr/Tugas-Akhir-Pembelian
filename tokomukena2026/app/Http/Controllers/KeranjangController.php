<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// TAMBAHKAN BARIS INI:
use App\Models\Barang; 

class KeranjangController extends Controller
{
    // method daftar barang
    public function daftarbarang()
    {
        // Sekarang Laravel tahu di mana mencari class Barang
        $barang = Barang::all();

        // kirim ke halaman view
        return view('galeri', [ 
            'barang' => $barang,
        ]); 
    }
}