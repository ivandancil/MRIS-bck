<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Request;
use App\Models\RequestItem;
use Illuminate\Http\Request as HttpRequest;

class RequestController extends Controller
{

public function store(HttpRequest $request)
{
    $validated = $request->validate([
        'items' => 'required|array|min:1',
        'items.*.date' => 'nullable|date',
        'items.*.itemName' => 'required|string',
        'items.*.quantity' => 'required',
        'items.*.unit' => 'required|string',
        'items.*.unitPrice' => 'nullable',
        'items.*.amount' => 'nullable',
        'items.*.supplier' => 'nullable|string',
        'items.*.description' => 'nullable|string',
    ]);

    $req = Request::create([]); // create request record

    foreach ($validated['items'] as $item) {
        // Auto calculate amount
        if ((!isset($item['amount']) || $item['amount'] === '') &&
            isset($item['quantity'], $item['unitPrice'])
        ) {
            $item['amount'] = (float)$item['quantity'] * (float)$item['unitPrice'];
        }

        // Create request item with proper mapping
        $req->items()->create([
            'date'        => $item['date'] ?? null,
            'item_name'   => $item['itemName'],
            'quantity'    => $item['quantity'],
            'unit'        => $item['unit'],
            'unit_price'  => $item['unitPrice'] ?? null,
            'amount'      => $item['amount'] ?? null,
            'supplier'    => $item['supplier'] ?? null,
            'description' => $item['description'] ?? null,
        ]);
    }

    return response()->json([
        'message' => 'Request created successfully',
        'request' => $req->load('items'),
    ], 201);
}


public function update(HttpRequest $request, $id)
{
    $parent = Request::with('items')->find($id);

    if (!$parent) {
        return response()->json([
            'message' => 'Request not found'
        ], 404);
    }

    $data = $request->validate([
        'items' => 'required|array',
        'items.*.id' => 'nullable|integer',
        'items.*.date' => 'nullable|date',
        'items.*.itemName' => 'required|string',
        'items.*.quantity' => 'required',
        'items.*.unit' => 'required|string',
        'items.*.unitPrice' => 'nullable',
        'items.*.amount' => 'nullable',
        'items.*.supplier' => 'nullable|string',
        'items.*.description' => 'nullable|string',
    ]);

    $incomingItems = collect($data['items']);

    // -------------------------------------------
    // 1️⃣ Delete removed items
    // -------------------------------------------
    $existingItemIds = $parent->items->pluck('id');
    $incomingItemIds = $incomingItems->pluck('id')->filter();

    $itemsToDelete = $existingItemIds->diff($incomingItemIds);

    if ($itemsToDelete->count()) {
        RequestItem::whereIn('id', $itemsToDelete)->delete();
    }

    // -------------------------------------------
    // 2️⃣ Insert or Update items
    // -------------------------------------------
    foreach ($incomingItems as $item) {

        // Auto calculate amount (Option A)
        if ((!isset($item['amount']) || $item['amount'] === '') &&
            isset($item['quantity'], $item['unitPrice'])
        ) {
            $item['amount'] = (float)$item['quantity'] * (float)$item['unitPrice'];
        }

        // Map request keys → database columns
        $mapped = [
            'date'        => $item['date'] ?? null,
            'item_name'   => $item['itemName'],
            'quantity'    => $item['quantity'],
            'unit'        => $item['unit'],
            'unit_price'  => $item['unitPrice'] ?? null,
            'amount'      => $item['amount'] ?? null,
            'supplier'    => $item['supplier'] ?? null,
            'description' => $item['description'] ?? null,
        ];

        // UPDATE existing item
        if (isset($item['id'])) {
            RequestItem::where('id', $item['id'])->update($mapped);
        }

        // INSERT new item
        else {
            $mapped['request_id'] = $parent->id;
            RequestItem::create($mapped);
        }
    }

    return response()->json([
        'message' => 'Request updated successfully',
        'request' => $parent->load('items'),
    ], 200);
}


    public function show($id)
{
    $request = Request::with('items')->find($id);

    if (!$request) {
        return response()->json([
            'message' => 'Request not found'
        ], 404);
    }

    return response()->json($request);
}


    public function index()
    {
        return Request::with('items')->get();
    }

        // =======================================
    // DELETE A REQUEST AND ALL ITS ITEMS
    // =======================================

public function destroyRequest($id)
{
    $request = Request::with('items')->find($id);

    if (!$request) {
        return response()->json(['message' => 'Request not found'], 404);
    }

    $request->items()->delete();
    $request->delete();

    return response()->json(['message' => 'Request and its items deleted successfully'], 200);
}


}
