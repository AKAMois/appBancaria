<?php

namespace Database\Seeders;

use App\Models\TipusCompte;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipusCompteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Creo los 3 tipos de cuenta que se piden
        TipusCompte::create([
            'nom' => 'Estalvi',
            'descripcio' => 'Compte per guardar els teus estalvis',
        ]);
        TipusCompte::create([
            'nom' => 'Corrent',
            'descripcio' => 'Compte per les operacions del dia a dia',
        ]);
        TipusCompte::create([
            'nom' => 'Inversions',
            'descripcio' => 'Compte per gestionar les teves inversions',
        ]);
    }
}
