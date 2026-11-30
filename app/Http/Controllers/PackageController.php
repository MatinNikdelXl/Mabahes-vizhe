<?php

namespace App\Http\Controllers;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return response()->json([$packages]);
    }

    public function store(Request $request)
    {
        $package = Package::create($request->all());
        return response()->json($package, 201);
    }

    public function update(Request $request, Package $package)
    {
        $package->update($request->all());
        return response()->json($package, 200);
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return response()->json([
            'message' => 'Package deleted successfully.',
            'id'=>$package->id
        ]);
    }




}
