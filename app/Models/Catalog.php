<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    use HasFactory;

    // Nama table (jika beda dengan default 'catalogs')
    protected $table = 'catalogs';

    // Kolom yang bisa diisi (fillable)
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'gambar',
    ];
}
