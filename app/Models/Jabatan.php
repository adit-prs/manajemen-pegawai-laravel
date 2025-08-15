<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    //
    use HasUuids;

    protected $table = 'jabatan';
    protected $fillable = [
        'nama_jabatan',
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
