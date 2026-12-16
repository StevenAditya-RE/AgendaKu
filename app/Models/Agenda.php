<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = [
        'nama_kegiatan',
        'kategori',
        'gambar',
        'tanggal_kegiatan',
        'lokasi',
        'penyelenggara',
        'deskripsi',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];
}