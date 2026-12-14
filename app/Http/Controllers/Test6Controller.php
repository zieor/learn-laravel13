<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Test6Controller extends Controller
{
    //

    public function show(){
        $authors=DB::table('authors')->get();

        $books=DB::table('books')
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->where('books.price', '>', 1000)
            ->select('books.*', 'authors.name as author_name')
            ->get();




        return view('test6', ['authors' => $authors, 'books' => $books ]);

    }
}
