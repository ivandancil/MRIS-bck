<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyPurchase extends Model
{
    use HasFactory;

    protected $table = 'daily_purchases';

    protected $fillable = [
        'inventory_id',
        'qty',
        'purchase_date',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'qty' => 'integer',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}
