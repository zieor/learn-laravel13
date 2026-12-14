<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function hello()
    {
        return view('hello');
    }
    public function hi()
    {
        $users = [
            'Мамизюглер',
            'Чатджипитун',
            'Сетка',
            'Дудин Даниил',
            'СмокотИн Данил'
        ];
        $surname = "Абрыганов";
        $name = "Черт";
        $class1 = "blue";
        $id = 10;
        $html = "<b><i>Нет, да, а вот Егор просто бегемот и пузочес, а Макс не имя, а мессенджер</i></b>";
        return view('hi.hello.hi', ['surname' => $surname, 'name' => $name, 'users' => $users,
            'class1' => $class1, 'html' => $html, 'id' => $id] );
    }
}
