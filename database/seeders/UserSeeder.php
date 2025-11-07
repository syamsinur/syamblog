<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'M. Nur Syamsi Maulidi',
            'username' => 'nursyamsi',
            'email' => 'syamsinur455@gmail.com',
            'password' => Hash::make('syamsi123'),
            'remember_token' => Str::random(10),
        ]);

        User::factory(5)->create();
    }
}
