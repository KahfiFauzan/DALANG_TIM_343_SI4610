<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiPembelian extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'jenis',
        'address',
        'jumlah',
        'status',
        'bukti_pembayaran'
    ];
}