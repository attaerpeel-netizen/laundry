<?php

namespace App\Http\Controllers;

use App\Models\JenisBarang;
use App\Models\Karyawan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $start = today()->subDays(6);
        $daily = Transaksi::query()
            ->whereDate('Date', '>=', $start)
            ->select('Date')
            ->selectRaw('COUNT(*) AS jumlah, SUM(Total) AS pendapatan')
            ->groupBy('Date')
            ->get()
            ->keyBy(fn (Transaksi $row) => Carbon::parse($row->Date)->toDateString());

        $chart = collect(range(0, 6))->map(function (int $offset) use ($start, $daily): array {
            $date = $start->copy()->addDays($offset);
            $row = $daily->get($date->toDateString());

            return [
                'label' => $date->locale('id')->translatedFormat('D'),
                'date' => $date->toDateString(),
                'transactions' => (int) ($row?->jumlah ?? 0),
                'revenue' => (float) ($row?->pendapatan ?? 0),
            ];
        });

        return view('dashboard.index', [
            'customerCount' => Pelanggan::count(),
            'employeeCount' => Karyawan::count(),
            'typeCount' => JenisBarang::count(),
            'transactionCount' => Transaksi::count(),
            'revenue' => (float) Transaksi::sum('Total'),
            'todayCount' => Transaksi::whereDate('Date', today())->count(),
            'todayRevenue' => (float) Transaksi::whereDate('Date', today())->sum('Total'),
            'recentTransactions' => Transaksi::with(['pelanggan', 'karyawan', 'jenisBarang'])
                ->orderByDesc('Date')
                ->orderByDesc('Id_Trans')
                ->limit(6)
                ->get(),
            'chart' => $chart,
        ]);
    }
}
