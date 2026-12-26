<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'     => 'Kasir Puede',
            'email'    => 'kasir@warungpuede.test',
            'password' => bcrypt('12345'),
        ]);
    }
}