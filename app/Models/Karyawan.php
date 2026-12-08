<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $primaryKey = 'Id_Karyawan';

    public $timestamps = false;

    protected $fillable = ['Nama_Karyawan', 'No_Telp'];

    public function getRouteKeyName(): string
    {
        return 'Id_Karyawan';
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'Id_Karyawan', 'Id_Karyawan');
    }
}
