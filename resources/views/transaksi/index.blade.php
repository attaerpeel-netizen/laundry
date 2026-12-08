@extends('layouts.app')
@section('title', 'Data Transaksi')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h3 class="text-2xl font-bold text-white mb-1">Daftar Transaksi</h3>
        <p class="text-sm text-slate-400">Kelola semua data transaksi masuk dan keluar.</p>
    </div>
    <a href="{{ route('transaksi.create') }}" class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold px-5 py-2.5 rounded-lg transition-all shadow-[0_0_15px_rgba(6,182,212,0.4)]">
        + Transaksi Baru
    </a>
</div>

<div class="glass-panel rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/5 border-b border-white/10 text-slate-300 text-sm">
                    <th class="p-4 font-semibold">ID</th>
                    <th class="p-4 font-semibold">Tanggal</th>
                    <th class="p-4 font-semibold">Pelanggan</th>
                    <th class="p-4 font-semibold">Layanan</th>
                    <th class="p-4 font-semibold">Berat</th>
                    <th class="p-4 font-semibold">Total</th>
                    <th class="p-4 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-white/5">
                @forelse($transaksi as $t)
                <tr class="hover:bg-white/[0.02] transition-colors">
                    <td class="p-4 text-cyan-400">#{{ $t->Id_Trans }}</td>
                    <td class="p-4">{{ \Carbon\Carbon::parse($t->Date)->format('d M Y') }}</td>
                    <td class="p-4">{{ $t->pelanggan->Nama_Pelanggan ?? '-' }}</td>
                    <td class="p-4">
                        <span class="bg-slate-800 border border-slate-700 px-2 py-1 rounded text-xs">
                            {{ $t->jenisBarang->Nama_Barang ?? '-' }}
                        </span>
                    </td>
                    <td class="p-4">{{ $t->Berat }} Kg</td>
                    <td class="p-4 font-medium text-emerald-400">Rp {{ number_format($t->Total, 0, ',', '.') }}</td>
                    <td class="p-4 text-center">
                        <button class="text-slate-400 hover:text-cyan-400 transition-colors mx-1">Edit</button>
                        <button class="text-slate-400 hover:text-rose-400 transition-colors mx-1">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-slate-500">Belum ada data transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection