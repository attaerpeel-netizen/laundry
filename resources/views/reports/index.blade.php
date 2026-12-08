@extends('layouts.app')

@section('title', 'Laporan')
@section('section', 'Laporan')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">ANALISIS BISNIS</p><h1>Laporan</h1><p class="page-description">Ringkasan transaksi dan pendapatan dari data tersimpan.</p></div>
        <div class="heading-actions no-print">
            <a class="button button-secondary" href="{{ route('laporan.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 17v3h16v-3"/></svg>Ekspor CSV
            </a>
            <button class="button button-primary" type="button" data-print><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V4h10v4m-10 9H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v6H7z"/></svg>Cetak</button>
        </div>
    </div>
    <section class="surface report-filter no-print">
        <form class="filter-toolbar report-filter-form" method="GET" action="{{ route('laporan.index') }}">
            <label class="filter-control"><span>Dari tanggal</span><input type="date" name="start_date" value="{{ $startDate }}" required></label>
            <label class="filter-control"><span>Sampai tanggal</span><input type="date" name="end_date" value="{{ $endDate }}" required></label>
            <button type="submit" class="button button-secondary">Tampilkan laporan</button>
        </form>
    </section>
    <section class="report-summary">
        <article class="surface report-metric"><span>Periode laporan</span><strong>{{ \Illuminate\Support\Carbon::parse($startDate)->locale('id')->translatedFormat('d M Y') }} — {{ \Illuminate\Support\Carbon::parse($endDate)->locale('id')->translatedFormat('d M Y') }}</strong></article>
        <article class="surface report-metric"><span>Total berat laundry</span><strong>{{ number_format($totalWeight, 2, ',', '.') }} <small>kg</small></strong></article>
        <article class="surface report-metric report-revenue"><span>Total pendapatan</span><strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong></article>
    </section>
    <section class="surface table-card report-table">
        <div class="table-toolbar"><div><p class="eyebrow">RINCIAN PERIODE</p><h2>Daftar transaksi</h2></div><span class="count-pill">{{ number_format($records->total(), 0, ',', '.') }} transaksi</span></div>
        @if ($records->isEmpty())
            <div class="empty-state"><h3>Tidak ada transaksi pada periode ini</h3><p>Pilih rentang tanggal lain untuk menampilkan laporan.</p></div>
        @else
            <div class="table-wrap"><table>
                <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Jenis barang</th><th>Berat</th><th class="align-right">Total</th></tr></thead>
                <tbody>@foreach ($records as $record)
                    <tr>
                        <td>{{ $record->Date?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                        <td>{{ $record->pelanggan?->Nama_Pelanggan ?? '—' }}</td>
                        <td>{{ $record->jenisBarang?->Nama_Barang ?? '—' }}</td>
                        <td>{{ number_format((float) $record->Berat, 2, ',', '.') }} kg</td>
                        <td class="align-right money">Rp {{ number_format((float) $record->Total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach</tbody>
            </table></div>
            <div class="pagination-wrap">{{ $records->links() }}</div>
        @endif
    </section>
@endsection
