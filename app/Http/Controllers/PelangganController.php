<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::query()->withCount('transaksi');
        $search = trim((string) $request->query('q'));

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('Nama_Pelanggan', 'like', "%{$search}%")
                    ->orWhere('No_Telp', 'like', "%{$search}%")
                    ->orWhere('Alamat', 'like', "%{$search}%");
            });
        }

        return view('catalog.index', [
            'title' => 'Pelanggan',
            'description' => 'Kelola data dan riwayat pelanggan laundry.',
            'records' => $query->orderBy('Nama_Pelanggan')->paginate(12)->withQueryString(),
            'columns' => [
                ['key' => 'Nama_Pelanggan', 'label' => 'Nama'],
                ['key' => 'No_Telp', 'label' => 'No. telepon'],
                ['key' => 'Alamat', 'label' => 'Alamat'],
                ['key' => 'transaksi_count', 'label' => 'Transaksi'],
            ],
            'search' => $search,
            'routePrefix' => 'pelanggan',
        ]);
    }

    public function create()
    {
        return view('catalog.form', [
            'title' => 'Tambah pelanggan',
            'record' => new Pelanggan,
            'routePrefix' => 'pelanggan',
            'fields' => $this->fields(),
        ]);
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validated($request));

        return to_route('pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load(['transaksi' => fn ($query) => $query
            ->with(['jenisBarang', 'karyawan'])
            ->orderByDesc('Date')
            ->limit(10)]);

        return view('catalog.show', [
            'title' => 'Detail pelanggan',
            'record' => $pelanggan,
            'routePrefix' => 'pelanggan',
            'fields' => [
                ['key' => 'Nama_Pelanggan', 'label' => 'Nama pelanggan'],
                ['key' => 'No_Telp', 'label' => 'Nomor telepon'],
                ['key' => 'Alamat', 'label' => 'Alamat'],
            ],
            'transactions' => $pelanggan->transaksi,
            'transactionTitle' => 'Riwayat transaksi pelanggan',
        ]);
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('catalog.form', [
            'title' => 'Ubah pelanggan',
            'record' => $pelanggan,
            'routePrefix' => 'pelanggan',
            'fields' => $this->fields(),
        ]);
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validated($request));

        return to_route('pelanggan.show', $pelanggan)->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksi()->exists()) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki transaksi.');
        }

        $pelanggan->delete();

        return to_route('pelanggan.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'Nama_Pelanggan' => ['required', 'string', 'max:100'],
            'No_Telp' => ['nullable', 'string', 'max:15'],
            'Alamat' => ['nullable', 'string', 'max:65535'],
        ]);
    }

    private function fields(): array
    {
        return [
            ['name' => 'Nama_Pelanggan', 'label' => 'Nama pelanggan', 'required' => true],
            ['name' => 'No_Telp', 'label' => 'Nomor telepon', 'type' => 'tel'],
            ['name' => 'Alamat', 'label' => 'Alamat', 'type' => 'textarea'],
        ];
    }
}
