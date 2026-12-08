<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Import semua Model yang dibutuhkan
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Karyawan;
use App\Models\JenisBarang;

class transaksi extends Controller
{
    // 1. Menampilkan Halaman Daftar Transaksi
    public function index()
    {
        // Mengambil transaksi beserta relasinya ke tabel lain
        $transaksi = Transaksi::with(['pelanggan', 'karyawan', 'jenisBarang'])->get();
        
        return view('transaksi.index', compact('transaksi'));
    }

    // 2. Menampilkan Halaman Form Tambah Transaksi
    public function create()
    {
        // Mengambil data master untuk diisi ke dalam dropdown form
        $pelanggan = Pelanggan::all();
        $karyawan = Karyawan::all();
        $jenis_barang = JenisBarang::all();
        
        return view('transaksi.create', compact('pelanggan', 'karyawan', 'jenis_barang'));
    }

    // 3. Memproses Data dari Form dan Menyimpannya ke Database
    public function store(Request $request)
    {
        // Validasi data yang masuk
        $request->validate([
            'Date' => 'required|date',
            'Id_Karyawan' => 'required|integer',
            'Id_Pelanggan' => 'required|integer',
            'Id_Jenis' => 'required|integer',
            'Berat' => 'required|numeric',
            'Tarif' => 'required|numeric',
            'Total' => 'required|numeric',
            'Notes' => 'nullable|string'
        ]);

        // Simpan ke tabel transaksi
        Transaksi::insert([
            'Date' => $request->Date,
            'Id_Karyawan' => $request->Id_Karyawan,
            'Id_Pelanggan' => $request->Id_Pelanggan,
            'Id_Jenis' => $request->Id_Jenis,
            'Berat' => $request->Berat,
            'Tarif' => $request->Tarif,
            'Total' => $request->Total,
            'Notes' => $request->Notes
        ]);

        // Arahkan kembali ke halaman index
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }
}