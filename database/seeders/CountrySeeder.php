<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $names = ['Россия', 'Белорусия', 'Германия', 'Австралия', 'Негры', 'Америка', ];
        $name = $names[array_rand($names)];

        for ($i = 0; $i < 3; $i++) {
        DB::table('countries')->insert([
            'name'=>$name,
        ]);

        }
    }
}
