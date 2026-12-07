<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'nama_perusahaan',
        'deskripsi',
        'visi',
        'misi',
        'email',
        'telepon',
        'alamat',
    ];
}
