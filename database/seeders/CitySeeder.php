<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\City;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        for ($i = 1; $i <= 5; $i++) {

            $names = ['Томск', 'Новосибирск', 'Москва', 'Бостон', 'Бурмалда', 'Екатеринбург', 'Париж', 'СвистонЛэнд' ];
            $name = $names[array_rand($names)];

            DB::table('cities')->insert([
               'name'=>$name,
            ]);
        }
    }
}
