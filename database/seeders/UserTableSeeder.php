<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //create or update the default administrator
        User::updateOrCreate([
            'email'     => 'admin@gmail.com',
        ], [
            'name'      => 'Administrator',
            'password'  => bcrypt('admin12345'),
        ]);
    }
}

