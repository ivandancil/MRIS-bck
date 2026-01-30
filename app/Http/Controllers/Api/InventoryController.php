<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;
use App\Models\DailyPurchase;


class InventoryController extends Controller
{
    /**
     * List all inventories
     */
    public function index()
    {
        return response()->json(Inventory::all(), 200);
    }

    /**
     * Store new inventory item
     */

    

 public function store(Request $request)
{
   \Log::info('Incoming inventory request:', $request->all());

$validated = $request->validate([
    'item_code' => 'required',
    'item_name' => 'required|string',
    'category' => 'required|string',
    'model' => 'nullable|string',
    'qty' => 'required|integer',
    'unit' => 'required|string',
    'unit_cost' => 'required|numeric',
    'supplier' => 'nullable|string',
    'last_purchased' => 'nullable|date',
    'receipt_number' => 'nullable|string',
]);

$inventory = Inventory::create($validated);


    // Add daily purchase record
    DailyPurchase::create([
        'inventory_id' => $inventory->id,
        'qty' => $inventory->qty,
        'purchase_date' => now()->toDateString(),
    ]);

    return response()->json([
        'message' => 'Inventory item added successfully.',
        'data' => $inventory
    ], 201);
}


    /**
     * Show single item
     */
    public function show($id)
    {
        $item = Inventory::find($id);

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        return response()->json($item, 200);
    }

    /**
     * Update item
     */
    public function update(Request $request, $id)
    {
        $item = Inventory::find($id);

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $request->validate([
            'item_code' => 'required|string|unique:inventories,item_code,' . $id,
            'item_name' => 'required|string',
            'category' => 'required|string',
            'model' => 'nullable|string',
            'qty' => 'required|integer',
            'unit' => 'required|string',
            'unit_cost' => 'required|numeric',
            'supplier' => 'nullable|string',
            'last_purchased' => 'nullable|date',
        ]);

        $item->update($request->all());

        return response()->json([
            'message' => 'Inventory item updated successfully.',
            'data' => $item
        ], 200);
    }

    /**
     * Delete item
     */
    public function destroy($id)
    {
        $item = Inventory::find($id);

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $item->delete();

        return response()->json(['message' => 'Inventory item deleted successfully.'], 200);
    }

    public function dailyPurchased()
{
    $today = now()->toDateString();

    $purchases = DailyPurchase::with('inventory')
        ->whereDate('purchase_date', $today)
        ->get();

    return response()->json($purchases, 200);
}

public function search(Request $request)
{
    $name = $request->query('name');

    if (!$name) {
        return response()->json([]);
    }

    $items = Inventory::where('item_name', 'LIKE', "%$name%")->get();

    return response()->json($items);
}


}
