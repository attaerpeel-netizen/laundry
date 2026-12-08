<?php

namespace Tests\Feature;

use App\Models\JenisBarang;
use App\Models\Karyawan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Tests\Support\CreatesLaundrySchema;
use Tests\TestCase;

class LaundryManagementTest extends TestCase
{
    use CreatesLaundrySchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createLaundrySchema();
    }

    public function test_transaction_total_is_calculated_and_tariff_is_saved_as_a_snapshot(): void
    {
        $customer = Pelanggan::create(['Nama_Pelanggan' => 'Nadia Putri']);
        $employee = Karyawan::create(['Nama_Karyawan' => 'Raka']);
        $type = JenisBarang::create(['Nama_Barang' => 'Cuci reguler', 'Tarif' => 7000]);

        $response = $this->post(route('transaksi.store'), [
            'Date' => '2026-11-09',
            'Id_Pelanggan' => $customer->Id_Pelanggan,
            'Id_Karyawan' => $employee->Id_Karyawan,
            'Id_Jenis' => $type->Id_Jenis,
            'Berat' => '5.00',
            'Tarif' => '7000.00',
            'Notes' => 'Antar sore',
        ]);

        $transaction = Transaksi::query()->firstOrFail();
        $response->assertRedirect(route('transaksi.show', $transaction));
        $this->assertSame('35000.00', $transaction->Total);
        $this->assertSame('7000.00', $transaction->Tarif);

        $type->update(['Tarif' => 9000]);
        $this->assertSame('7000.00', $transaction->fresh()->Tarif);
    }

    public function test_customer_with_transactions_cannot_be_deleted(): void
    {
        $customer = Pelanggan::create(['Nama_Pelanggan' => 'Nadia Putri']);
        $employee = Karyawan::create(['Nama_Karyawan' => 'Raka']);
        $type = JenisBarang::create(['Nama_Barang' => 'Cuci reguler', 'Tarif' => 7000]);
        Transaksi::create([
            'Date' => '2026-11-09',
            'Id_Karyawan' => $employee->Id_Karyawan,
            'Id_Pelanggan' => $customer->Id_Pelanggan,
            'Id_Jenis' => $type->Id_Jenis,
            'Berat' => 2,
            'Tarif' => 7000,
            'Total' => 14000,
        ]);

        $response = $this->delete(route('pelanggan.destroy', $customer));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('pelanggan', ['Id_Pelanggan' => $customer->Id_Pelanggan]);
    }

    public function test_report_exports_the_selected_period_as_csv(): void
    {
        $customer = Pelanggan::create(['Nama_Pelanggan' => 'Nadia Putri']);
        $employee = Karyawan::create(['Nama_Karyawan' => 'Raka']);
        $type = JenisBarang::create(['Nama_Barang' => 'Cuci reguler', 'Tarif' => 7000]);
        Transaksi::create([
            'Date' => '2026-11-09',
            'Id_Karyawan' => $employee->Id_Karyawan,
            'Id_Pelanggan' => $customer->Id_Pelanggan,
            'Id_Jenis' => $type->Id_Jenis,
            'Berat' => 2,
            'Tarif' => 7000,
            'Total' => 14000,
        ]);

        $this->get(route('laporan.export', [
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
        ]))->assertDownload('laporan-laundry-2026-11-01-2026-11-30.csv');
    }

    public function test_management_pages_render_for_each_resource(): void
    {
        $customer = Pelanggan::create(['Nama_Pelanggan' => 'Nadia Putri']);
        $employee = Karyawan::create(['Nama_Karyawan' => 'Raka']);
        $type = JenisBarang::create(['Nama_Barang' => 'Cuci reguler', 'Tarif' => 7000]);
        $transaction = Transaksi::create([
            'Date' => '2026-11-09',
            'Id_Karyawan' => $employee->Id_Karyawan,
            'Id_Pelanggan' => $customer->Id_Pelanggan,
            'Id_Jenis' => $type->Id_Jenis,
            'Berat' => 2,
            'Tarif' => 7000,
            'Total' => 14000,
        ]);

        foreach ([
            route('pelanggan.index'),
            route('pelanggan.create'),
            route('pelanggan.show', $customer),
            route('pelanggan.edit', $customer),
            route('karyawan.index'),
            route('karyawan.create'),
            route('karyawan.show', $employee),
            route('karyawan.edit', $employee),
            route('jenis-barang.index'),
            route('jenis-barang.create'),
            route('jenis-barang.show', $type),
            route('jenis-barang.edit', $type),
            route('transaksi.index'),
            route('transaksi.create'),
            route('transaksi.show', $transaction),
            route('transaksi.edit', $transaction),
            route('laporan.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
