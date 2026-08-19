<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Creo el usuario administrador tal como pide el enunciado
        //correo: admin@admin.cat  Contraseña: admin1234
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@admin.cat',
            'password' => Hash::make('admin1234'),
        ]);
    }
}
