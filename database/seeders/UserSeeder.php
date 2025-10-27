<?php

namespace Database\Seeders;


use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'id'=>1
            ],
            [
                'name' => 'Igor Santos Siqueira',
                'email' => 'dev@grupomulticap.com.br',
                'email_verified_at' => now(),
                'password' => Hash::make('dev@grupomulticap.com.br'), // password
                'remember_token' => Str::random(10)
            ]
        );
    }
}
