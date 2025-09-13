<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\User;

class userSeeder extends Seeder
{
    /**
     * Run he database seeds.
     */
    public function run()

    {
        user::factory()->count(20)->create();
        //
    }
}
