<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class PaginateController extends Controller
{
    //
    public function index()
    {
        $categories = Category::paginate(20)->withQueryString();
        return view('paginates.index', compact('categories'));
    }

    public function index2()
    {
        $categories = Category::simplePaginate(20)->withQueryString();
        return view('paginates.index', compact('categories'));
    }

}
