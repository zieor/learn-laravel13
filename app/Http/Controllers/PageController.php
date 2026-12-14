<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return 'Об';
    }

    public function contacts()
    {
        return 'Контакты';
    }

    public function page1()
    {
        return '1';
    }

    public function page2()
    {
        return '2';
    }

    public function page3()
    {
        return '3';
    }
}
