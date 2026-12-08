@extends('layouts.app')

@section('title', 'Dashboard')
@section('section', 'Dashboard')

@section('content')
    <div class="page-heading dashboard-heading">
        <div>
            <p class="eyebrow">OVERVIEW</p>
            <h1>Selamat datang kembali</h1>
            <p class="page-description">Pantau operasional laundry Anda dari satu tempat.</p>
        </div>
        <a class="button button-primary" href="{{ route('transaksi.create') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
            Transaksi baru
        </a>
    </div>

    <section class="stats-grid" aria-label="Ringkasan bisnis">
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon stat-blue"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20Zm12-15.5a3.5 3.5 0 0 1 0 7"/></svg></span><span class="stat-label">Total pelanggan</span></div>
            <div class="stat-value">{{ number_format($customerCount, 0, ',', '.') }}</div>
            <div class="stat-foot">Terdaftar di database</div>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon stat-green"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20v-1.5a7.5 7.5 0 0 1 15 0V20Z"/></svg></span><span class="stat-label">Total karyawan</span></div>
            <div class="stat-value">{{ number_format($employeeCount, 0, ',', '.') }}</div>
            <div class="stat-foot">Tim operasional aktif</div>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span class="stat-icon stat-sand"><svg viewBox="0 0 24 24"><path d="M8 5h11.5v15H5V8.5L8 5Z"/><path d="M8 5v4H5m4 4h7m-7 3h7"/></svg></span><span class="stat-label">Total transaksi</span></div>
            <div class="stat-value">{{ number_format($transactionCount, 0, ',', '.') }}</div>
            <div class="stat-foot">{{ number_format($todayCount, 0, ',', '.') }} transaksi hari ini</div>
        </article>
        <article class="stat-card stat-card-revenue">
            <div class="stat-top"><span class="stat-icon stat-teal"><svg viewBox="0 0 24 24"><path d="M12 3v18m5-13a3 3 0 0 0-3-3H9a3 3 0 0 0 0 6h6a3 3 0 0 1 0 6H9a3 3 0 0 1-3-3"/></svg></span><span class="stat-label">Total pendapatan</span></div>
            <div class="stat-value stat-value-currency">Rp {{ number_format($revenue, 0, ',', '.') }}</div>
            <div class="stat-foot">Rp {{ number_format($todayRevenue, 0, ',', '.') }} hari ini</div>
        </article>
    </section>

    <section class="dashboard-grid">
        <article class="surface chart-card">
            <div class="section-heading">
                <div><p class="eyebrow">7 HARI TERAKHIR</p><h2>Aktivitas laundry</h2></div>
            </div>
            @php($maxTransactions = max(1, (int) $chart->max('transactions')))
            @php($maxRevenue = max(1, (float) $chart->max('revenue')))
            <div class="chart-pair">
                <div class="mini-chart">
                    <div class="mini-chart-heading"><span class="chart-legend"><i></i> Transaksi</span></div>
                    <div class="activity-chart" role="img" aria-label="Jumlah transaksi per hari selama tujuh hari terakhir">
                        @foreach ($chart as $day)
                            <div class="chart-column" title="{{ $day['transactions'] }} transaksi · {{ $day['date'] }}">
                                <div class="bar-track"><div class="bar-fill" style="height: {{ max(6, ($day['transactions'] / $maxTransactions) * 100) }}%"></div></div>
                                <span class="chart-day">{{ $day['label'] }}</span>
                                <span class="chart-count">{{ $day['transactions'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mini-chart">
                    <div class="mini-chart-heading"><span class="chart-legend revenue-legend"><i></i> Pendapatan</span></div>
                    <div class="activity-chart" role="img" aria-label="Pendapatan per hari selama tujuh hari terakhir">
                        @foreach ($chart as $day)
                            <div class="chart-column" title="Rp {{ number_format($day['revenue'], 0, ',', '.') }} · {{ $day['date'] }}">
                                <div class="bar-track"><div class="bar-fill revenue-bar" style="height: {{ max(6, ($day['revenue'] / $maxRevenue) * 100) }}%"></div></div>
                                <span class="chart-day">{{ $day['label'] }}</span>
                                <span class="chart-count">{{ $day['revenue'] > 0 ? number_format($day['revenue'] / 1000, 0, ',', '.').'k' : '0' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </article>

        <article class="surface today-card">
            <div class="section-heading"><div><p class="eyebrow">HARI INI</p><h2>Ringkasan layanan</h2></div></div>
            <div class="today-total"><span>{{ number_format($todayCount, 0, ',', '.') }}</span><small>transaksi tercatat</small></div>
            <div class="today-divider"></div>
            <div class="today-row"><span>Pendapatan hari ini</span><strong>Rp {{ number_format($todayRevenue, 0, ',', '.') }}</strong></div>
            <div class="today-row"><span>Jenis layanan</span><strong>{{ number_format($typeCount, 0, ',', '.') }} jenis</strong></div>
            <a href="{{ route('laporan.index') }}" class="text-link">Lihat laporan <span aria-hidden="true">→</span></a>
        </article>
    </section>

    <section class="surface table-card dashboard-recent">
        <div class="section-heading">
            <div><p class="eyebrow">TERBARU</p><h2>Transaksi terakhir</h2></div>
            <a href="{{ route('transaksi.index') }}" class="text-link">Semua transaksi <span aria-hidden="true">→</span></a>
        </div>
        @if ($recentTransactions->isEmpty())
            <div class="empty-state"><span class="empty-icon">—</span><h3>Belum ada transaksi</h3><p>Transaksi baru akan tampil di sini.</p><a class="button button-secondary" href="{{ route('transaksi.create') }}">Buat transaksi pertama</a></div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>No. transaksi</th><th>Pelanggan</th><th>Jenis layanan</th><th>Tanggal</th><th class="align-right">Total</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($recentTransactions as $record)
                        <tr>
                            <td><a class="table-id" href="{{ route('transaksi.show', $record) }}">#{{ $record->Id_Trans }}</a></td>
                            <td>{{ $record->pelanggan?->Nama_Pelanggan ?? '—' }}</td>
                            <td>{{ $record->jenisBarang?->Nama_Barang ?? '—' }}</td>
                            <td>{{ $record->Date?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                            <td class="align-right money">Rp {{ number_format((float) $record->Total, 0, ',', '.') }}</td>
                            <td><a class="row-arrow" href="{{ route('transaksi.show', $record) }}" aria-label="Lihat transaksi">→</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
