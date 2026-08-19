<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Este modelo representa la tabla 'users' de la base de datos.
// Extiende Authenticatable para que Laravel sepa que con este modelo
// se puede hacer login, logout, recordar sesión, etc.
class User extends Authenticatable
{
    // HasFactory → nos permite crear usuarios de prueba fácilmente con User::factory()
    // Notifiable → permite enviar notificaciones al usuario (como emails de recuperar contraseña)
    use HasFactory, Notifiable;

    // Campos que se pueden rellenar con User::create([...]) o $user->update([...])
    // Si un campo no está aquí, Laravel lo ignora para evitar que alguien
    // envíe campos maliciosos por un formulario (protección de asignación masiva)
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Campos que se ocultan cuando convertimos el modelo a JSON o array.
    // Por ejemplo, si devolvemos el usuario por una API, la contraseña no aparecerá.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Aquí le decimos a Laravel cómo tratar ciertos campos automáticamente:
    // - email_verified_at → lo convierte a un objeto Carbon (para trabajar con fechas)
    // - password → cuando lo asignamos, lo hashea automáticamente (nunca se guarda en plano)
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relación con Client (uno a uno)
    // Un usuario tiene un solo perfil de cliente asociado.
    // Con $user->client podemos acceder a sus datos (DNI, teléfono, etc.)
    public function client()
    {
        return $this->hasOne(Client::class);
    }
}
