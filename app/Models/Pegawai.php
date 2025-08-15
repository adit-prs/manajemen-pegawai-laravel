<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    //
    use HasUuids;

    protected $table = 'pegawai';
    protected $fillable = [
        'nip',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'jenis_kelamin',
        'golongan',
        'eselon',
        'id_jabatan',
        'id_tempat_tugas',
        'agama',
        'id_unit_kerja',
        'nomor_hp',
        'npwp',
    ];

    protected $hidden = [
        'created_at',
        'deleted_at',
    ];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id');
    }

    public function tempat_tugas()
    {
        return $this->belongsTo(TempatTugas::class, 'id_tempat_tugas', 'id');
    }

    public function unit_kerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja', 'id');
    }
}
