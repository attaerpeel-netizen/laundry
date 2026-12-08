<?php

namespace Tests\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesLaundrySchema
{
    protected function createLaundrySchema(): void
    {
        Schema::create('karyawan', function (Blueprint $table): void {
            $table->increments('Id_Karyawan');
            $table->string('Nama_Karyawan', 100)->nullable();
            $table->string('No_Telp', 15)->nullable();
        });

        Schema::create('pelanggan', function (Blueprint $table): void {
            $table->increments('Id_Pelanggan');
            $table->string('Nama_Pelanggan', 100)->nullable();
            $table->string('No_Telp', 15)->nullable();
            $table->text('Alamat')->nullable();
        });

        Schema::create('jenis_barang', function (Blueprint $table): void {
            $table->increments('Id_Jenis');
            $table->string('Nama_Barang', 100)->nullable();
            $table->decimal('Tarif', 10, 2)->nullable();
        });

        Schema::create('transaksi', function (Blueprint $table): void {
            $table->increments('Id_Trans');
            $table->date('Date')->nullable();
            $table->unsignedInteger('Id_Karyawan')->nullable()->index();
            $table->unsignedInteger('Id_Pelanggan')->nullable()->index();
            $table->unsignedInteger('Id_Jenis')->nullable()->index();
            $table->decimal('Berat', 5, 2)->nullable();
            $table->decimal('Tarif', 10, 2)->nullable();
            $table->decimal('Total', 12, 2)->nullable();
            $table->text('Notes')->nullable();
            $table->foreign('Id_Karyawan')->references('Id_Karyawan')->on('karyawan');
            $table->foreign('Id_Pelanggan')->references('Id_Pelanggan')->on('pelanggan');
            $table->foreign('Id_Jenis')->references('Id_Jenis')->on('jenis_barang');
        });
    }
}
