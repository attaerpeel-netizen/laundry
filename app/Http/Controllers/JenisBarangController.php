<?php

namespace App\Http\Controllers;

use App\Models\JenisBarang;
use Illuminate\Http\Request;

class JenisBarangController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisBarang::query()->withCount('transaksi');
        $search = trim((string) $request->query('q'));

        if ($search !== '') {
            $query->where('Nama_Barang', 'like', "%{$search}%");
        }

        return view('catalog.index', [
            'title' => 'Jenis barang',
            'description' => 'Atur jenis layanan dan tarif per kilogram.',
            'records' => $query->orderBy('Nama_Barang')->paginate(12)->withQueryString(),
            'columns' => [
                ['key' => 'Nama_Barang', 'label' => 'Jenis barang'],
                ['key' => 'Tarif', 'label' => 'Tarif / kg', 'type' => 'currency'],
                ['key' => 'transaksi_count', 'label' => 'Digunakan pada'],
            ],
            'search' => $search,
            'routePrefix' => 'jenis-barang',
        ]);
    }

    public function create()
    {
        return view('catalog.form', [
            'title' => 'Tambah jenis barang',
            'record' => new JenisBarang,
            'routePrefix' => 'jenis-barang',
            'fields' => $this->fields(),
        ]);
    }

    public function store(Request $request)
    {
        JenisBarang::create($this->validated($request));

        return to_route('jenis-barang.index')->with('success', 'Jenis barang berhasil ditambahkan.');
    }

    public function show(JenisBarang $jenisBarang)
    {
        $jenisBarang->load(['transaksi' => fn ($query) => $query
            ->with(['pelanggan', 'karyawan'])
            ->orderByDesc('Date')
            ->limit(10)]);

        return view('catalog.show', [
            'title' => 'Detail jenis barang',
            'record' => $jenisBarang,
            'routePrefix' => 'jenis-barang',
            'fields' => [
                ['key' => 'Nama_Barang', 'label' => 'Nama barang'],
                ['key' => 'Tarif', 'label' => 'Tarif per kilogram', 'type' => 'currency'],
            ],
            'transactions' => $jenisBarang->transaksi,
            'transactionTitle' => 'Transaksi menggunakan jenis barang ini',
        ]);
    }

    public function edit(JenisBarang $jenisBarang)
    {
        return view('catalog.form', [
            'title' => 'Ubah jenis barang',
            'record' => $jenisBarang,
            'routePrefix' => 'jenis-barang',
            'fields' => $this->fields(),
        ]);
    }

    public function update(Request $request, JenisBarang $jenisBarang)
    {
        $jenisBarang->update($this->validated($request));

        return to_route('jenis-barang.show', $jenisBarang)->with('success', 'Jenis barang berhasil diperbarui.');
    }

    public function destroy(JenisBarang $jenisBarang)
    {
        if ($jenisBarang->transaksi()->exists()) {
            return back()->with('error', 'Jenis barang tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $jenisBarang->delete();

        return to_route('jenis-barang.index')->with('success', 'Jenis barang berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'Nama_Barang' => ['required', 'string', 'max:100'],
            'Tarif' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ]);
    }

    private function fields(): array
    {
        return [
            ['name' => 'Nama_Barang', 'label' => 'Nama barang', 'required' => true],
            ['name' => 'Tarif', 'label' => 'Tarif per kilogram (Rp)', 'type' => 'number', 'step' => '0.01', 'min' => 0, 'required' => true],
        ];
    }
}
