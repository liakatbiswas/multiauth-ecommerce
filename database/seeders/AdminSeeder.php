<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'liakatbiswas@gmail.com',
            'photo' => null,
            'password' => Hash::make('liakatbiswas'),
            'token' => Str::random(60),
        ]);
    }
}
