<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Este modelo representa la tabla 'registre_bizums'.
// Cada registro es una transferencia de dinero entre dos cuentas bancarias.
// Guarda quién envió, quién recibió, cuándo y cuánto.
class RegistreBizum extends Model
{
    // Campos asignables masivamente
    protected $fillable = ['idCompteOrigen', 'idCompteDesti', 'dataBizum', 'quantitat'];

    // Relación con la cuenta que ENVIÓ el dinero
    // Necesitamos especificar 'idCompteOrigen' como clave foránea porque el nombre
    // no sigue la convención de Laravel (que esperaría 'compte_id' por defecto).
    // Con $bizum->CompteOrigen accedemos al objeto Compte que hizo la transferencia.
    public function CompteOrigen()
    {
        return $this->belongsTo(Compte::class, 'idCompteOrigen');
    }

    // Relación con la cuenta que RECIBIÓ el dinero
    // Igual que la anterior pero para el destino.
    // Con $bizum->compteDesti accedemos al objeto Compte que recibió el dinero.
    public function compteDesti()
    {
        return $this->belongsTo(Compte::class, 'idCompteDesti');
    }
}
