<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'Id_Pelanggan';

    public $timestamps = false;

    protected $fillable = ['Nama_Pelanggan', 'No_Telp', 'Alamat'];

    public function getRouteKeyName(): string
    {
        return 'Id_Pelanggan';
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'Id_Pelanggan', 'Id_Pelanggan');
    }
}
