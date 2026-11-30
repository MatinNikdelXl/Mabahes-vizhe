<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrders;
use App\Http\Requests\UpdateOrders;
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

    public function store(StoreOrders $request)
    {


        $order = order::create($request->validated());
        $order->load(['karbar', 'rest']);

        return response()->json([
            'message' => 'order added successfully',
            'data' => $order,
        ], 201);
    }

    public function update(UpdateOrders $request, $id)
    {
        $order = order::findOrFail($id);



        $order->update($request->validated());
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
