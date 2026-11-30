<?php

namespace App\Http\Controllers;

use App\Models\rest;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use App\Http\Requests\StoreFoodRequest;

class RestController extends Controller
{
    public function show()
    {
       $rest = rest::all();
       return response()->json([
        'message' => 'Food List',
        'data' => $rest]);
    }

    public function store(Request $request)
    {
        $rest = rest::create($request->all());
        return response()->json(['message' => 'Food added successfully','data' => $rest]);
    }

    public function update(Request $request, rest $rest, $id)
    {
        $rest = Rest::findOrFail($id);
        $rest->update($request->all());

        return response()->json(['message' => 'RestList updated successfully','data' => $rest]);
    }

    public function destroy(Request $request, rest $rest, $id)
    {
        $rest =rest::findOrFail($id);
        $rest->delete($request->all());
        return response()->json(['message' => 'RestList deleted successfully','data' => $rest]);
    }

}


