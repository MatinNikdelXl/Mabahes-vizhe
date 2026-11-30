<?php

namespace App\Http\Controllers;

use App\Models\order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = order::with(['karbar', 'rest'])->get();

        return response()->json([
            'message' => 'order list',
            'data' => $orders,
        ]);
    }

    public function show($id)
    {
        $order = order::with(['karbar', 'rest'])->findOrFail($id);

        return response()->json([
            'message' => 'order details',
            'data' => $order,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'karbar_id' => ['required', 'exists:karbars,id'],
            'food_id' => ['required', 'exists:rests,id'],
        ]);

        $order = order::create($data);
        $order->load(['karbar', 'rest']);

        return response()->json([
            'message' => 'order added successfully',
            'data' => $order,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $order = order::findOrFail($id);

        $data = $request->validate([
            'karbar_id' => ['sometimes', 'required', 'exists:karbars,id'],
            'food_id' => ['sometimes', 'required', 'exists:rests,id'],
        ]);

        $order->update($data);
        $order->load(['karbar', 'rest']);

        return response()->json([
            'message' => 'order updated successfully',
            'data' => $order,
        ]);
    }

    public function destroy($id)
    {
        $order = order::with(['karbar', 'rest'])->findOrFail($id);
        $order->delete();

        return response()->json([
            'message' => 'order deleted successfully',
            'data' => $order,
        ]);
    }
}
