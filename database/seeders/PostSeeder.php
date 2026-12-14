<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $names = ['mail.ru', 'gmail.com', 'yandex.ru', 'email.com', ];
        $name = $names[array_rand($names)];

        for ($i = 0; $i <= 10; $i++) {
            DB::table('posts')->insert([
                'title'=>Str::random(10),
                'slug'=> Str::slug('post-' . Str::random(6)) . '@' . $name, //'slug'  => (string) Str::uuid(),
                'text'=>Str::random(6) . '/' . Str::random(7) . '/storage/photos/',
                'likes'=>rand(0, 1000),

            ]);
        }
    }
}
