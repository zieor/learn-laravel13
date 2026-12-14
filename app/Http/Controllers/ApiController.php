<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdRequest;
use App\Models\Prod;
use App\Models\Product;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    //
    public function index(){
        return response()->json(Product::all());
    }

    public function store(StoreProdRequest $request){
        return response()->json( Product::create($request->all()),201);
    }

    public function update(StoreProdRequest $request, Product $product){
        $product->update($request->all());
        return response()->json($product,201);
    }

    public function destroy(Product $product){
        $product->delete();
        return response()->json(null,204);
    }

    // Route::delete("/products/{product}", [ApiController::class, "destroy"]);

    public function show(Product $product){
        return response()->json($product);
    }
}
