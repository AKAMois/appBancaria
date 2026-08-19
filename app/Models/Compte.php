<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Este modelo representa la tabla 'comptes' (cuentas bancarias).
// Cada cuenta pertenece a un cliente y tiene un tipo (ahorro, corriente, inversiones).
class Compte extends Model
{
    // Campos asignables masivamente
    protected $fillable = ['client_id', 'tipus_compte_id', 'iban', 'alias', 'saldo'];

    // Relación con Client (muchos a uno)
    // Una cuenta pertenece a un único cliente.
    // Con $compte->client accedemos al dueño de la cuenta.
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Relación con TipusCompte (muchos a uno)
    // Una cuenta tiene un tipo asignado (ahorro, corriente...).
    // Con $compte->tipusCompte obtenemos el objeto con el nombre del tipo.
    public function tipusCompte()
    {
        return $this->belongsTo(TipusCompte::class);
    }

    // Relación con otras cuentas a través de los bizums (muchos a muchos con sí mismo)
    // Una cuenta puede haber enviado dinero a muchas otras cuentas.
    // La tabla 'registre_bizums' actúa de tabla intermedia entre las dos cuentas.
    // withPivot() nos permite acceder también a la cantidad y la fecha del bizum.
    public function cuentasConMovimientos()
    {
        return $this->belongsToMany(
            Compte::class,
            'registre_bizums',  // tabla intermedia
            'idCompteOrigen',   // columna que apunta a esta cuenta
            'idCompteDesti'     // columna que apunta a la cuenta destino
        )->withPivot(['quantitat', 'dataBizum']);
    }
}
