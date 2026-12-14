<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show($name)
    {
        return 'Один шоу ' . $name;
    }

    public function all($surname,$name)
    {
        return 'Все ' . $name . ' ' . $surname;
    }

    public function info()
    {
        return 'Информация';
    }

    public function show2($name){
        $users = [
            'user1' => 'city1',
            'user2' => 'city2',
            'user3' => 'city3',
            'user4' => 'city4',
            'user5' => 'city5',
        ];
        if (array_key_exists($name, $users)) {
            return $users[$name];
        }

        return 'Пользователь не найден';
    }

    public function showByIndex($id)
    {
        $users = [
            'user1',
            'user2',
            'user3',
            'user4',
            'user5',
        ];

        if (isset($users[$id])) {
            return $users[$id];
        }

        return 'Неверный индекс пользователя';
    }

    public function city($code)
    {
        $cities = [
            'msk' => 'Moscow',
            'spb' => 'Saint Petersburg',
            'ekb' => 'Yekaterinburg',
        ];

        if (array_key_exists($code, $cities)) {
            return $cities[$code];
        }

        return 'Город не найден';
    }

    public function coordinates($row, $col)
    {
        $users = [
            ['user1', 'user2', 'user3'],
            ['user4', 'user5', 'user6'],
            ['user7', 'user8', 'user9'],
        ];

        if (isset($users[$row]) && isset($users[$row][$col])) {
            return $users[$row][$col];
        }

        return 'Пользователь по данным координатам не существует';
    }
}
