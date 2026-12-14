<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdRequest;
use App\Models\Cat;
use App\Models\Prod;
use App\Models\Product;
use Illuminate\Http\Request;

class ProdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $prods = Prod::all();
        return view('prods.index', ['prods'=>$prods]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $cats=Cat::all();
        return view('prods.create', ['cats'=>$cats]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProdRequest $request)
    {
        //
       /* $request->validate([
            'name'=>'required|max:16|min:1|unique:prods,name',
            'description'=>'nullable|max:5000',
            'quantity'=>'required|integer|min:0',
            'price'=>'required|decimal:2|min:0.01',
            'email'=>'required|email|max:255',
            'cat_id'=>'required|exists:cats,id'
        ]);*/

        /*Prod::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'quantity'=>$request->quantity,
            'price'=>$request->price,
            'email'=>$request->email,
            'cat_id'=>$request->cat_id,
        ]);*/

        Prod::create($request->all());

        return redirect()->route('prods.index');



    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return view('prods.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $prod)
    {

        return view('prods.edit', ['prod'=>$prod]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
