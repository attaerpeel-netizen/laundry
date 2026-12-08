@extends('layouts.app')

@section('title', $title)
@section('section', $title)

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">INFORMASI DATA</p><h1>{{ $title }}</h1><p class="page-description">Informasi tersimpan pada database laundry.</p></div>
        <div class="heading-actions"><a class="button button-secondary" href="{{ route($routePrefix.'.index') }}">Kembali</a><a class="button button-primary" href="{{ route($routePrefix.'.edit', $record) }}">Ubah data</a></div>
    </div>
    <section class="surface detail-card">
        <div class="detail-grid">
            @foreach ($fields as $field)
                @php($value = data_get($record, $field['key']))
                <div class="detail-item"><span>{{ $field['label'] }}</span><strong>@if (($field['type'] ?? '') === 'currency')Rp {{ number_format((float) $value, 0, ',', '.') }}@else{{ filled($value) ? $value : '—' }}@endif</strong></div>
            @endforeach
        </div>
    </section>
    @if (isset($transactions))
        <section class="surface table-card detail-history">
            <div class="section-heading"><div><p class="eyebrow">RIWAYAT</p><h2>{{ $transactionTitle }}</h2></div></div>
            @if ($transactions->isEmpty())
                <div class="empty-state compact"><h3>Belum ada transaksi</h3><p>Transaksi terkait akan tampil di sini.</p></div>
            @else
                <div class="table-wrap"><table>
                    <thead><tr><th>No. transaksi</th><th>Tanggal</th><th>Pelanggan</th><th>Jenis barang</th><th class="align-right">Total</th></tr></thead>
                    <tbody>@foreach ($transactions as $transaction)
                        <tr>
                            <td><a class="table-id" href="{{ route('transaksi.show', $transaction) }}">#{{ $transaction->Id_Trans }}</a></td>
                            <td>{{ $transaction->Date?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                            <td>{{ $transaction->pelanggan?->Nama_Pelanggan ?? '—' }}</td>
                            <td>{{ $transaction->jenisBarang?->Nama_Barang ?? '—' }}</td>
                            <td class="align-right money">Rp {{ number_format((float) $transaction->Total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach</tbody>
                </table></div>
            @endif
        </section>
    @endif
@endsection
