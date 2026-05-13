<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class modelMahasiswa extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'program_studi',
        'angkatan'
    ];
}
