<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate] = $this->validatedDates($request);
        $records = $this->query($startDate, $endDate)
            ->orderByDesc('Date')
            ->orderByDesc('Id_Trans')
            ->paginate(20)
            ->withQueryString();

        return view('reports.index', [
            'records' => $records,
            'customers' => Pelanggan::orderBy('Nama_Pelanggan')->get(),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalWeight' => (float) $this->query($startDate, $endDate)->sum('Berat'),
            'totalRevenue' => (float) $this->query($startDate, $endDate)->sum('Total'),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        [$startDate, $endDate] = $this->validatedDates($request);
        $rows = $this->query($startDate, $endDate)
            ->orderBy('Date')
            ->orderBy('Id_Trans')
            ->get();

        return response()->streamDownload(function () use ($rows): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID', 'Tanggal', 'Pelanggan', 'Jenis barang', 'Berat (kg)', 'Tarif (Rp/kg)', 'Total (Rp)', 'Karyawan', 'Catatan']);

            foreach ($rows as $record) {
                fputcsv($output, [
                    $record->Id_Trans,
                    $record->Date?->format('Y-m-d'),
                    $this->spreadsheetSafe($record->pelanggan?->Nama_Pelanggan),
                    $this->spreadsheetSafe($record->jenisBarang?->Nama_Barang),
                    $record->Berat,
                    $record->Tarif,
                    $record->Total,
                    $this->spreadsheetSafe($record->karyawan?->Nama_Karyawan),
                    $this->spreadsheetSafe($record->Notes),
                ]);
            }

            fclose($output);
        }, "laporan-laundry-{$startDate}-{$endDate}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function query(string $startDate, string $endDate): Builder
    {
        return Transaksi::query()
            ->with(['pelanggan', 'karyawan', 'jenisBarang'])
            ->whereDate('Date', '>=', $startDate)
            ->whereDate('Date', '<=', $endDate);
    }

    private function validatedDates(Request $request): array
    {
        $data = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);
        $startDate = $data['start_date'] ?? today()->startOfMonth()->toDateString();
        $endDate = $data['end_date'] ?? today()->toDateString();

        if (Carbon::parse($endDate)->lt(Carbon::parse($startDate))) {
            throw ValidationException::withMessages([
                'end_date' => 'Tanggal akhir harus sama dengan atau setelah tanggal mulai.',
            ]);
        }

        return [$startDate, $endDate];
    }

    private function spreadsheetSafe(?string $value): string
    {
        if ($value !== null && preg_match('/^[\s]*[=+\-@]/u', $value) === 1) {
            return "'".$value;
        }

        return $value ?? '';
    }
}
