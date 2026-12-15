<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outlet extends Model
{
    protected $table = 'tb_outlet';
    protected $primaryKey = 'id_outlet';
    public $timestamps = false;
    protected $fillable = [
        'nama_outlet',
        'alamat_outlet',
        'no_tlp',
    ];
}
