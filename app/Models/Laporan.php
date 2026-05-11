<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Laporan extends Model
{
        use HasFactory;

        protected $table = 'laporan';

        protected $fillable = [
        'nama',
        'alamat',
        'pekerjaan',
        'foto_laporan_path',
    ];
}
