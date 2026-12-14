<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Psy\Util\Str;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        for ($i = 0; $i <= 20; $i++) {
        $names = ['Ян','Кирил','Кайл','Карл','Сергей'];
        $name= $names[array_rand($names)];

        $surnames = ['Лексингтонов', 'Даун', 'Зелений', 'Стулов', 'Подстулов'];
        $surname= $surnames[array_rand($surnames)];



            DB::table('employees')->insert([
                'name' => $name,
                'surname' => $surname,
                'age' => rand(18, 27),
                'salary' => rand(1000, 588000),
            ]);
        }
    }
}
