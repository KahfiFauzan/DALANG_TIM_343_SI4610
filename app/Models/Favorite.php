<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['user_id', 'catalog_id'];

    public function catalog()
    {
        return $this->belongsTo(Catalog::class);
    }
}