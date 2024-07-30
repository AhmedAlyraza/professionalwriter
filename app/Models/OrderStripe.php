<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStripe extends Model
{
    use HasFactory;

    protected $table = 'stripes';

    protected $fillable = [
        'order_id',
        'checkout_session_id',
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }

}