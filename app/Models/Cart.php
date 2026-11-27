<?php
// app/Models/Cart.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'catalog_id', 'jumlah'];

    public function catalog()
    {
        return $this->belongsTo(Catalog::class);
    }
}
