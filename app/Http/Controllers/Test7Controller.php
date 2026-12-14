<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class Test7Controller extends Controller
{
    //
    public function dashboard(){
        return view('dashboard');

    }

    public function index(){
//
//        $product= Product::find(6);
//        $product->delete();

        Product::destroy(4);
        Product::destroy([10,11,12]);

        Product::find(3)->update(['active'=>false]);



        $product = Product::find(2);
        $product->name='Сыр';
        $product->description='Сыр с васей';
        $product->save();


        $product = Product::find(3);
        $product->update([
           'name'=>'Старик вася',
           'description'=>'Еще хуже и хуже',
           'date' => '1980-12-12'
        ]);


        return Product::all();

//        $products = Product::all();

//        $product = Product::where('id', '=', 2)->orderBy('id', 'desc')->first();
//        $product = Product::find(1,2,3);

      /*  $newProduct = new Product();
        $newProduct->name="Ряженка";
        $newProduct->description="Ряженка сладкая";
        $newProduct->price="8.00";
        $newProduct->date="2020-12-20";
        $newProduct->quantity=124;
        $newProduct->active=true;
        $newProduct->category_id=49;
       $newProduct->save(); */

        /* $new=Product::create([
            'name'=>'Ряженка',
            'description'=>'Ряженка not Сладкая',
            'price'=>9.00,
            'date'=>'1998-12-04',
            'quantity'=>12,
            'active'=>true,
            'category_id'=>49,
        ]);
        return $new;*/

//        $product = Product::all();
//        return $product;

//        return view('test7.index');
    }


}
