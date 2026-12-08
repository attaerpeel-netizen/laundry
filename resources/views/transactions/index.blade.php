@extends('layouts.app')

@section('title', 'Transaksi')
@section('section', 'Transaksi')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">OPERASIONAL</p><h1>Transaksi</h1><p class="page-description">Catat layanan, berat, dan pendapatan dengan rapi.</p></div>
        <a class="button button-primary" href="{{ route('transaksi.create') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>Transaksi baru</a>
    </div>
    <section class="surface table-card">
        <form class="filter-toolbar" method="GET" action="{{ route('transaksi.index') }}">
            <label class="search-form filter-search">
                <span class="sr-only">Cari transaksi</span>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari pelanggan, layanan, catatan">
            </label>
            <label class="filter-control"><span class="sr-only">Tanggal mulai</span><input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}"></label>
            <label class="filter-control"><span class="sr-only">Tanggal akhir</span><input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}"></label>
            <label class="filter-control customer-filter"><span class="sr-only">Pelanggan</span>
                <select name="customer"><option value="">Semua pelanggan</option>@foreach ($customers as $customer)<option value="{{ $customer->Id_Pelanggan }}" @selected(($filters['customer'] ?? '') == $customer->Id_Pelanggan)>{{ $customer->Nama_Pelanggan }}</option>@endforeach</select>
            </label>
            <button type="submit" class="button button-secondary">Filter</button>
            @if (collect($filters)->filter()->isNotEmpty())<a href="{{ route('transaksi.index') }}" class="clear-filters">Reset</a>@endif
        </form>
        @if ($records->isEmpty())
            <div class="empty-state"><span class="empty-icon">—</span><h3>{{ collect($filters)->filter()->isNotEmpty() ? 'Transaksi tidak ditemukan' : 'Belum ada transaksi' }}</h3><p>{{ collect($filters)->filter()->isNotEmpty() ? 'Sesuaikan filter atau kata kunci.' : 'Transaksi yang dibuat akan muncul di sini.' }}</p>@if (collect($filters)->filter()->isEmpty())<a class="button button-secondary" href="{{ route('transaksi.create') }}">Catat transaksi pertama</a>@endif</div>
        @else
            <div class="table-toolbar table-toolbar-sub"><div><h2>Daftar transaksi</h2><p>{{ number_format($records->total(), 0, ',', '.') }} data ditemukan</p></div></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>No. transaksi</th><th>Tanggal</th><th>Pelanggan</th><th>Jenis layanan</th><th>Berat</th><th class="align-right">Total</th><th></th></tr></thead>
                    <tbody>@foreach ($records as $record)
                        <tr>
                            <td><a class="table-id" href="{{ route('transaksi.show', $record) }}">#{{ $record->Id_Trans }}</a></td>
                            <td>{{ $record->Date?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                            <td>{{ $record->pelanggan?->Nama_Pelanggan ?? '—' }}</td>
                            <td>{{ $record->jenisBarang?->Nama_Barang ?? '—' }}</td>
                            <td>{{ number_format((float) $record->Berat, 2, ',', '.') }} kg</td>
                            <td class="align-right money">Rp {{ number_format((float) $record->Total, 0, ',', '.') }}</td>
                            <td><a class="row-arrow" href="{{ route('transaksi.show', $record) }}" aria-label="Lihat transaksi">→</a></td>
                        </tr>
                    @endforeach</tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $records->links() }}</div>
        @endif
    </section>
@endsection
