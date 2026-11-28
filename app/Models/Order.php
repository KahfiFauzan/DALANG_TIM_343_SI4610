<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Catalog;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'catalog_id',
        'invoice_number',
        'transaction_id',
        'quantity',
        'total_price',
        'address',
        'status',
        'payment_method',
        'snap_token',
        'shipping_status',
        'shipping_location',
        'rating',
        'review'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function catalog()
    {
        return $this->belongsTo(Catalog::class);
    }

}
