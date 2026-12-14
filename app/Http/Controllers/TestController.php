<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(){
        return "Вернуть все данные обо всех объектах";
    }
    public function show($id)
    {
        return "Вернуть все данные об объекте по его ID - " . $id;
    }

    public function create()
    {
        return "Форма для создания нового объекта";
    }

    public function store(Request $request)
    {
        return "Создание нового объекта";
    }

    public function edit($id)
    {
        return "Форма для редактирования объекта по его ID - " . $id;
    }

    public function update(Request $request, $id){
        return "Обновление данных об объекте по его ID - " . $id;
    }

    public function destroy($id)
    {
        return "Удаление объекта по его ID - " . $id;
    }
}
