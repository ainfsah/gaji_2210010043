<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;
    protected $table = 'karyawan';
    protected $fillable = [
        'nik',
        'nama_lengkap',
        'handphone',
        'email',
        'tanggal_masuk',
        'pengguna_id'
    ];
    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function jabatanKaryawans()
    {
        return $this->hasMany(JabatanKaryawan::class);
    }
}
