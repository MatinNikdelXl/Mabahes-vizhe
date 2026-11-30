<?php

namespace App\Http\Controllers;

use App\Models\karbar;
use Illuminate\Http\Request;

class KarbarController extends Controller
{
    public function show()
    {
        $karbar = karbar::all();
        return response()->json([
            'message' => 'karbar List',
            'data' => $karbar]);
    }

    public function store(Request $request)
    {
        $karbar = karbar::create($request->all());
        return response()->json(['message' => 'karbar added successfully','data' => $karbar]);
    }

    public function update(Request $request, karbar $karbar, $id)
    {
        $karbar = karbar::findOrFail($id);
        $karbar->update($request->all());

        return response()->json(['message' => 'order updated successfully','data' => $karbar]);
    }

    public function destroy(Request $request, karbar $karbar, $id)
    {
        $karbar =karbar::findOrFail($id);
        $karbar->delete($request->all());
        return response()->json(['message' => 'karbar deleted successfully','data' => $karbar]);
    }
}
