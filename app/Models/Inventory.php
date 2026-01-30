<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventories';

    protected $fillable = [
        'item_code',
        'item_name',
        'category',
        'model',
        'qty',
        'unit',
        'unit_cost',
        'supplier',
        'last_purchased',
         'receipt_number',
    ];

    protected $casts = [
        'last_purchased' => 'date',
        'unit_cost' => 'decimal:2',
        'qty' => 'integer',
    ];

    public function dailyPurchases()
{
    return $this->hasMany(DailyPurchase::class);
}

}
