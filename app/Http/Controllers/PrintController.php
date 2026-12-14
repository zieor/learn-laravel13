<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    public function index(){
        return Product::all();
    }
    /*   public function show(string $id){
       return Product::findOrFail($id);
    }*/


    // Имя переменной которую получает метод (на основе класса модели) должно быть обязательно таким же как
    // и в маршруте
    public function show(Product $product){
        return $product;
    }
}
