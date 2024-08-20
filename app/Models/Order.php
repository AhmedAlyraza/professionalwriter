<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'email',
        'grand_total',
        'payment_method',
        'payment_status',
        'status',
        'currency',
        'coupon_id',
        'notes',
        'files_by_admin',
    ];

    protected $casts = [
        'files_by_admin' => 'array',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function orderinfo() {
        return $this->hasOne(OrderInfo::class);
    }

    public function orderstripe() {
        return $this->hasOne(OrderStripe::class);
    }

    public function coupon() {
        return $this->belongsTo(Coupon::class);
    }

}