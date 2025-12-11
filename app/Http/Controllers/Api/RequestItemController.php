<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RequestItem;
use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;

class RequestItemController extends Controller
{
    public function destroy($id)
    {
        $item = RequestItem::find($id);

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $requestId = $item->request_id;

        // Delete the item
        $item->delete();

        // Check if parent request still has other items
        $remainingItems = RequestItem::where('request_id', $requestId)->count();

        if ($remainingItems === 0) {
            // Delete the parent Request
            Request::where('id', $requestId)->delete();
        }

        return response()->json([
            'message' => 'Item deleted successfully'
        ], 200);
    }
}
