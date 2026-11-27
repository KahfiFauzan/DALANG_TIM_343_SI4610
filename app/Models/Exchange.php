<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exchange extends Model
{
    use HasFactory;

    protected $table = 'exchanges';

    protected $fillable = [
        'user_id',
        'status',
        'phone',
        'date',
        'time',
        'district',
        'subdistrict',
        'address',
        'additional_notes',
        'photo',
        'details', // pastikan ditambahkan di fillable
    ];
    
    protected $casts = [
        'details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
