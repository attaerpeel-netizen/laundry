<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $query = Karyawan::query()->withCount('transaksi');
        $search = trim((string) $request->query('q'));

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('Nama_Karyawan', 'like', "%{$search}%")
                    ->orWhere('No_Telp', 'like', "%{$search}%");
            });
        }

        return view('catalog.index', [
            'title' => 'Karyawan',
            'description' => 'Kelola data karyawan dan transaksi yang diproses.',
            'records' => $query->orderBy('Nama_Karyawan')->paginate(12)->withQueryString(),
            'columns' => [
                ['key' => 'Nama_Karyawan', 'label' => 'Nama'],
                ['key' => 'No_Telp', 'label' => 'No. telepon'],
                ['key' => 'transaksi_count', 'label' => 'Transaksi diproses'],
            ],
            'search' => $search,
            'routePrefix' => 'karyawan',
        ]);
    }

    public function create()
    {
        return view('catalog.form', [
            'title' => 'Tambah karyawan',
            'record' => new Karyawan,
            'routePrefix' => 'karyawan',
            'fields' => $this->fields(),
        ]);
    }

    public function store(Request $request)
    {
        Karyawan::create($this->validated($request));

        return to_route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(Karyawan $karyawan)
    {
        $karyawan->load(['transaksi' => fn ($query) => $query
            ->with(['jenisBarang', 'pelanggan'])
            ->orderByDesc('Date')
            ->limit(10)]);

        return view('catalog.show', [
            'title' => 'Detail karyawan',
            'record' => $karyawan,
            'routePrefix' => 'karyawan',
            'fields' => [
                ['key' => 'Nama_Karyawan', 'label' => 'Nama karyawan'],
                ['key' => 'No_Telp', 'label' => 'Nomor telepon'],
            ],
            'transactions' => $karyawan->transaksi,
            'transactionTitle' => 'Transaksi yang diproses',
        ]);
    }

    public function edit(Karyawan $karyawan)
    {
        return view('catalog.form', [
            'title' => 'Ubah karyawan',
            'record' => $karyawan,
            'routePrefix' => 'karyawan',
            'fields' => $this->fields(),
        ]);
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $karyawan->update($this->validated($request));

        return to_route('karyawan.show', $karyawan)->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        if ($karyawan->transaksi()->exists()) {
            return back()->with('error', 'Karyawan tidak dapat dihapus karena masih memproses transaksi.');
        }

        $karyawan->delete();

        return to_route('karyawan.index')->with('success', 'Karyawan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'Nama_Karyawan' => ['required', 'string', 'max:100'],
            'No_Telp' => ['nullable', 'string', 'max:15'],
        ]);
    }

    private function fields(): array
    {
        return [
            ['name' => 'Nama_Karyawan', 'label' => 'Nama karyawan', 'required' => true],
            ['name' => 'No_Telp', 'label' => 'Nomor telepon', 'type' => 'tel'],
        ];
    }
}
