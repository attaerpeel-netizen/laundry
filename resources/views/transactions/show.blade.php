@extends('layouts.app')

@section('title', 'Detail transaksi #'.$record->Id_Trans)
@section('section', 'Transaksi')

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">RINCIAN PESANAN</p><h1>Transaksi #{{ $record->Id_Trans }}</h1><p class="page-description">Dicatat {{ $record->Date?->locale('id')->translatedFormat('d F Y') ?? 'tanpa tanggal' }}.</p></div>
        <div class="heading-actions">
            <a class="button button-secondary" href="{{ route('transaksi.index') }}">Kembali</a>
            <a class="button button-primary" href="{{ route('transaksi.edit', $record) }}">Ubah transaksi</a>
        </div>
    </div>
    <section class="transaction-detail-grid">
        <article class="surface detail-card">
            <div class="section-heading"><div><p class="eyebrow">INFORMASI</p><h2>Detail layanan</h2></div><span class="count-pill">Tersimpan</span></div>
            <div class="detail-grid">
                <div class="detail-item"><span>Pelanggan</span><strong>{{ $record->pelanggan?->Nama_Pelanggan ?? '—' }}</strong></div>
                <div class="detail-item"><span>Karyawan</span><strong>{{ $record->karyawan?->Nama_Karyawan ?? '—' }}</strong></div>
                <div class="detail-item"><span>Jenis barang</span><strong>{{ $record->jenisBarang?->Nama_Barang ?? '—' }}</strong></div>
                <div class="detail-item"><span>Berat</span><strong>{{ number_format((float) $record->Berat, 2, ',', '.') }} kg</strong></div>
                <div class="detail-item"><span>Tarif tersimpan</span><strong>Rp {{ number_format((float) $record->Tarif, 0, ',', '.') }} / kg</strong></div>
                <div class="detail-item"><span>Catatan</span><strong>{{ filled($record->Notes) ? $record->Notes : '—' }}</strong></div>
            </div>
        </article>
        <aside class="surface amount-card">
            <p class="eyebrow">RINGKASAN PEMBAYARAN</p>
            <div class="amount-equation"><span>{{ number_format((float) $record->Berat, 2, ',', '.') }} kg</span><span>×</span><span>Rp {{ number_format((float) $record->Tarif, 0, ',', '.') }}</span></div>
            <div class="amount-separator"></div>
            <span class="amount-label">Total transaksi</span>
            <strong class="amount-value">Rp {{ number_format((float) $record->Total, 0, ',', '.') }}</strong>
            <form method="POST" action="{{ route('transaksi.destroy', $record) }}" data-confirm="Hapus transaksi ini secara permanen?">
                @csrf @method('DELETE')
                <button class="button button-danger button-full" type="submit">Hapus transaksi</button>
            </form>
        </aside>
    </section>
@endsection
