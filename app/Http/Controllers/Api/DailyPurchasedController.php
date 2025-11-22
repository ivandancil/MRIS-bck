<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DailyPurchase;
use Illuminate\Http\Request;

class DailyPurchaseController extends Controller
{
    /**
     * List all daily purchased items
     */
public function index()
{
    $dailyPurchases = DailyPurchase::with('inventory')->get();

    $data = $dailyPurchases->map(function($purchase) {

        $inventory = $purchase->inventory;

        return [
            'id' => $purchase->id,
            'itemCode' => $inventory->item_code ?? null,
            'itemName' => $inventory->item_name ?? null,
            'category' => $inventory->category ?? null,
            'model' => $inventory->model ?? null,
            'qty' => $purchase->qty,
            'unit' => $inventory->unit ?? null,
            'unitCost' => $inventory->unit_cost ?? null,
            'supplier' => $inventory->supplier ?? null,
            'purchase_date' => $purchase->purchase_date,
        ];
    });

    return response()->json($data, 200);
}

}
