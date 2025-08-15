<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    //
    use HasUuids;

    protected $table = 'unit_kerja';
    protected $fillable = [
        'nama_unit_kerja'
    ];
    protected $hidden = [
        'created_at',
        'deleted_at',
    ];

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'id_jabatan', 'id');
    }
}
