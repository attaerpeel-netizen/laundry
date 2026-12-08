<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisBarang extends Model
{
    protected $table = 'jenis_barang';

    protected $primaryKey = 'Id_Jenis';

    public $timestamps = false;

    protected $fillable = ['Nama_Barang', 'Tarif'];

    protected function casts(): array
    {
        return ['Tarif' => 'decimal:2'];
    }

    public function getRouteKeyName(): string
    {
        return 'Id_Jenis';
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'Id_Jenis', 'Id_Jenis');
    }
}
