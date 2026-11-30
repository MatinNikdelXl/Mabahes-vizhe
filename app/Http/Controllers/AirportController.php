<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use Illuminate\Http\Request;

class AirportController extends Controller
{
    //get
    public function index()
    {
       $Airport = Airport::all();
        return response()->json($Airport);
    }
    //post
    public function store()
    {
        $Airport = Airport::create(request()->all());
        return response()->json($Airport);
    }
   // delete
   //update
}
