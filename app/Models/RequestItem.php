<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestItem extends Model
{
    protected $fillable = [
        'request_id',
        'date',
        'item_name',
        'quantity',
        'unit',
        'unit_price',
        'amount',
        'supplier',
        'description',
    ];

    public function request()
    {
        return $this->belongsTo(Request::class);
    }
}