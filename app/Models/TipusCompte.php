<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Este modelo representa la tabla 'tipus_comptes'.
// Guarda los tipos de cuenta disponibles: Estalvi, Corrent, Inversions.
// Los crea el seeder, no el usuario.
class TipusCompte extends Model
{
    // Campos asignables masivamente
    protected $fillable = ['nom', 'descripcio', 'imatge'];

    // Relación con Compte (uno a muchos)
    // Un tipo de cuenta puede estar asignado a muchas cuentas bancarias.
    // Con $tipusCompte->comptes obtenemos todas las cuentas de ese tipo.
    public function comptes()
    {
        return $this->hasMany(Compte::class);
    }
}
