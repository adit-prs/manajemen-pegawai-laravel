<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TempatTugas extends Model
{
    //
    use HasUuids;

    protected $table = 'tempat_tugas';
    protected $fillable = [
        'nama_daerah'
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
