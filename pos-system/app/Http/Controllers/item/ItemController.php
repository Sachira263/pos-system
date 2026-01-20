<?php

namespace App\Http\Controllers\item;

use App\Http\Controllers\Controller;
use App\Models\item\Item;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Validation\ValidationException;

class ItemController extends Controller
{
    //  GET all items
    public function index()
    {
        try {
            $items = Item::all();
            return response()->json($items, 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error fetching items',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //  STORE new item
    public function store(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required|unique:items',
                'item_name' => 'required',
                'item_size' => 'required',
                'item_quantity' => 'required|integer',
            ]);

            $item = Item::create([
                'item_id' => $request->item_id,
                'item_name' => $request->item_name,
                'item_size' => $request->item_size,
                'item_quantity' => $request->item_quantity,
                'isActive' => 0
            ]);

            return response()->json([
                'message' => 'Item created successfully',
                'data' => $item
            ], 201);

        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error creating item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // GET single item (EDIT)
    public function edit($id)
    {
        try {
            $item = Item::find($id);

            if (!$item) {
                return response()->json(['message' => 'Item not found'], 404);
            }

            return response()->json($item, 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error fetching item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //  UPDATE item
    public function update(Request $request, $id)
    {
        try {
            $item = Item::find($id);

            if (!$item) {
                return response()->json(['message' => 'Item not found'], 404);
            }

            $request->validate([
                'item_name' => 'required',
                'item_size' => 'required',
                'item_quantity' => 'required|integer',
                'isActive' => 'required|boolean'
            ]);

            $item->update([
                'item_name' => $request->item_name,
                'item_size' => $request->item_size,
                'item_quantity' => $request->item_quantity,
                'isActive' => $request->isActive
            ]);

            return response()->json([
                'message' => 'Item updated successfully',
                'data' => $item
            ], 200);

        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error updating item',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    //  DELETE item
    public function destroy($id)
    {
        try {
            $item = Item::find($id);

            if (!$item) {
                return response()->json(['message' => 'Item not found'], 404);
            }

            $item->delete();

            return response()->json(['message' => 'Item deleted successfully'], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Error deleting item',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}


