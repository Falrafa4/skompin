<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';

    protected $fillable = [
        'nama',
        'kelas',
        'nis',
        'password',
        'id_role'
    ];

    protected $hidden = [
        'password'
    ];
}
