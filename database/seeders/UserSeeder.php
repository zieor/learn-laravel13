<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        for ($i = 0; $i < 10; $i++) {
            $names = ['Станислав','Егор','Кирилл','Данил', 'Жирабас', 'Сергей', 'Максим','Иван', 'Василий', 'Эдуард', 'Ян' ];
            $name = $names[array_rand($names)];

            $emails = ['.ru', '.com', '.dev'];
            $email = $emails[array_rand($emails)];

        DB::table('users')->insert([
            'name' => $name,
            'email' => Str::random(25) . '@mail' . $email,
            'password' => Hash::make('123245678'),
        ]);
        }
    }
}
