<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //buat aun
        User::create([
            'name' => 'Admin Fashion99',
            'email'=>'admin@fashion99.com',
            'password'=> Hash::make('admin123'),
        ]);
    }
}
