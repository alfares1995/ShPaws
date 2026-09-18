<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderAddress extends Model
{
    protected $fillable = [
        'order_id',
        'type',
        'first_name',
        'last_name',
        'company',
        'address_line_1',
        'address_line_2',
        'city',
        'state',
        'postal_code',
        'country',
        'phone',
    ];

    protected $casts = [
        'type' => 'string',
        'phone' => 'string',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
