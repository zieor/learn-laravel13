<?php

namespace Database\Seeders;

use App\Models\Test7;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Test7Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        Test7::factory()->count(100)->create();
    }
}
