@extends('layouts.app')

@section('title', $title)
@section('section', $title)

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">DATA MASTER</p><h1>{{ $title }}</h1><p class="page-description">{{ $description }}</p></div>
        <a class="button button-primary" href="{{ route($routePrefix.'.create') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>Tambah data</a>
    </div>

    <section class="surface table-card">
        <div class="table-toolbar">
            <div><h2>Daftar {{ strtolower($title) }}</h2><p>{{ number_format($records->total(), 0, ',', '.') }} data tersimpan</p></div>
            <form class="search-form" method="GET" action="{{ route($routePrefix.'.index') }}">
                <label class="sr-only" for="catalog-search">Cari {{ strtolower($title) }}</label>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                <input id="catalog-search" type="search" name="q" value="{{ $search }}" placeholder="Cari {{ strtolower($title) }}...">
                <button class="button button-quiet" type="submit">Cari</button>
            </form>
        </div>
        @if ($records->isEmpty())
            <div class="empty-state"><span class="empty-icon">—</span><h3>{{ $search ? 'Data tidak ditemukan' : 'Belum ada data' }}</h3><p>{{ $search ? 'Coba kata kunci yang berbeda.' : 'Tambahkan data pertama untuk mulai mengelola.' }}</p>@if (!$search)<a class="button button-secondary" href="{{ route($routePrefix.'.create') }}">Tambah data</a>@endif</div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr>@foreach ($columns as $column)<th>{{ $column['label'] }}</th>@endforeach<th class="actions-heading">Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($records as $record)
                        <tr>
                            @foreach ($columns as $column)
                                @php($value = data_get($record, $column['key']))
                                <td>
                                    @if (($column['type'] ?? '') === 'currency')
                                        <span class="money">Rp {{ number_format((float) $value, 0, ',', '.') }}</span>
                                    @elseif ($column['key'] === 'transaksi_count')
                                        <span class="count-pill">{{ number_format((int) $value, 0, ',', '.') }}</span>
                                    @else
                                        {{ filled($value) ? $value : '—' }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="row-actions">
                                <a class="action-link" href="{{ route($routePrefix.'.show', $record) }}">Detail</a>
                                <a class="action-link" href="{{ route($routePrefix.'.edit', $record) }}">Ubah</a>
                                <form method="POST" action="{{ route($routePrefix.'.destroy', $record) }}" data-confirm="Hapus data ini? Data yang masih memiliki transaksi tidak dapat dihapus.">
                                    @csrf @method('DELETE')
                                    <button class="action-link action-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $records->links() }}</div>
        @endif
    </section>
@endsection
