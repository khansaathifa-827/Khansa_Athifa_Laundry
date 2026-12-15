<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'tb_paket';
    protected $primaryKey = 'id_paket';
    public $timestamps = false;
    protected $fillable = [
        'id_outlet',
        'jenis_paket',
        'nama_paket',
        'harga',
        'stok',
    ];

    // Relasi paket dengan outlet
    public function outlet()
    {
        return $this->belongsTo(
            Outlet::class,
            'id_outlet',
            'id_outlet'
        );
    }
}
