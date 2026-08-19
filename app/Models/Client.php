<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Este modelo representa la tabla 'clients'.
// Un cliente es una persona registrada en la app, con sus datos personales.
// Siempre está vinculado a un User, que es quien puede iniciar sesión.
class Client extends Model
{
    // Campos que se pueden asignar masivamente al crear o actualizar un cliente
    protected $fillable = ['user_id', 'dni', 'data_naixement', 'telefon'];

    // Relación con User (muchos a uno)
    // Un cliente pertenece a un usuario. Con $client->user accedemos al nombre, email, etc.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con Compte (uno a muchos)
    // Un cliente puede tener varios cuentas bancarias.
    // Con $client->comptes obtenemos todas sus cuentas como una colección.
    // Con $client->comptes() podemos encadenar filtros adicionales antes de ejecutar la consulta.
    public function comptes()
    {
        return $this->hasMany(Compte::class);
    }
}
