<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $primaryKey = 'Id_Trans';

    public $timestamps = false;

    protected $fillable = [
        'Date',
        'Id_Karyawan',
        'Berat',
        'Id_Pelanggan',
        'Id_Jenis',
        'Tarif',
        'Total',
        'Notes',
    ];

    protected function casts(): array
    {
        return [
            'Date' => 'date',
            'Berat' => 'decimal:2',
            'Tarif' => 'decimal:2',
            'Total' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'Id_Trans';
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class, 'Id_Karyawan', 'Id_Karyawan');
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'Id_Pelanggan', 'Id_Pelanggan');
    }

    public function jenisBarang(): BelongsTo
    {
        return $this->belongsTo(JenisBarang::class, 'Id_Jenis', 'Id_Jenis');
    }
}
