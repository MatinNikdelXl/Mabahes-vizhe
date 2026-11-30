<?php

namespace App\Http\Controllers;

use App\Http\Requests\productStoreValidation;
use App\Models\Product;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;

class ProductController extends Controller
{
    //
    #[NoReturn]
    public function store(productStoreValidation $productStoreValidation)
    {
      //  $Product = product::create($request->all());

        return response()->json([
            'message' => 'Product created successfully', 'date' => $Product
        ]);
    }

    public function show(product $product)
    {
        return response()->json([
            'message' => 'Product retrieved successfully',
            'data' => $product
        ]);
    }

    public function update(product $product, Request $request){
      $product->update($request->all());
      $product=product::find($product->id);
      return response()->json([
          'message' => 'Product updated successfully', 'date' => $product
      ]);
    }

    public function destroy(product $product)
    {
        $product->delete();
        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }


}
