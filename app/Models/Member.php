<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'tb_member';
    protected $primaryKey = 'id_member';
    public $timestamps = false;
    protected $fillable = [
        'nama_pelanggan',
        'alamat_pelanggan',
        'jenis_kelamin',
        'no_tlp',
    ];
}
