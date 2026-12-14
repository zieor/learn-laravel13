<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;


class ShopController extends Controller
{
    //
    public function shop(){


        $discount = 'Скидка на все 20%';


        return view('shop', ['discount' => $discount]);


    }
}
