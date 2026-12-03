<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            User::create([
            'name' => 'Vlad',
            'email' => 'vlad@gmail.com',
            'password' => Hash::make('12345'),
            'is_admin' => true,
            'username' => 'vlad',
            'birth_date' => '2006-01-01',
        ]);


         User::create([
            'name' => 'VladUser',
            'email' => 'vladuser@gmail.com',
            'password' => Hash::make('12345'),
            'is_admin' => false,
            'username' => 'vladuser',
            'birth_date' => '2006-01-01',
        ]);
    }
}
// User::factory()->create([ - factory generete random info
