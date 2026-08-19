<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;  // Model Client per crear el registre de client
use App\Models\User;    // Model User per crear l'usuari
use Illuminate\Auth\Events\Registered; // Event que dispara el correu de verificació
use Illuminate\Http\RedirectResponse;  // Tipus de resposta: redirecció
use Illuminate\Http\Request;           // Conté les dades del formulari
use Illuminate\Support\Facades\Auth;   // Per fer login automàtic després del registre
use Illuminate\Support\Facades\Hash;   // Per xifrar la contrasenya
use Illuminate\Validation\Rules;       // Regles de validació per a contrasenyes
use Illuminate\View\View;              // Tipus de resposta: vista

// Aquest controlador gestiona el registre de nous usuaris.
// Modificat per crear també un Client associat al nou usuari.
class RegisteredUserController extends Controller
{
    // Mètode create(): mostra el formulari de registre
    // S'executa quan fas GET /register
    public function create(): View
    {
        // Retorna la vista del formulari de registre (resources/views/auth/register.blade.php)
        return view('auth.register');
    }

    // Mètode store(): processa les dades del formulari quan es prem "Registrar"
    // S'executa quan fas POST /register
    public function store(Request $request): RedirectResponse
    {
        // ── VALIDACIÓ ──────────────────────────────────────────────────────
        // $request->validate() comprova les dades del formulari.
        // Si alguna regla falla, Laravel redirigeix automàticament al formulari
        // amb els missatges d'error corresponents.
        $request->validate([
            // 'required': camp obligatori
            // 'string': ha de ser text
            // 'max:255': màxim 255 caràcters
            'name'           => ['required', 'string', 'max:255'],

            // 'lowercase': ha d'estar en minúscules
            // 'email': ha de tenir format de correu vàlid
            // 'unique:'.User::class: no pot existir ja a la taula users
            'email'          => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],

            // 'confirmed': ha d'haver un camp 'password_confirmation' amb el mateix valor
            // Rules\Password::defaults(): aplica les regles per defecte de Laravel (mínim 8 caràcters, etc.)
            'password'       => ['required', 'confirmed', Rules\Password::defaults()],

            // 'max:9': el DNI espanyol té 9 caràcters màxim (8 números + 1 lletra)
            // 'unique:clients,dni': no pot existir un altre client amb el mateix DNI
            'dni'            => ['required', 'string', 'max:9', 'unique:clients,dni'],

            // 'date': ha de ser una data vàlida
            'data_naixement' => ['required', 'date'],

            // 'max:15': un telèfon no té més de 15 dígits
            'telefon'        => ['required', 'string', 'max:15'],
        ]);

        // ── CREAR USUARI ───────────────────────────────────────────────────
        // User::create() insereix un nou registre a la taula 'users'.
        // Hash::make() xifra la contrasenya (mai guardem contrasenyes en text pla)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // ── CREAR CLIENT ASSOCIAT ──────────────────────────────────────────
        // Creem el Client vinculat a l'usuari que acabem de crear.
        // 'user_id' => $user->id: usem l'id de l'usuari nou (clau forana)
        // Això estableix la relació 1:1 entre User i Client.
        Client::create([
            'user_id'        => $user->id,
            'dni'            => $request->dni,
            'data_naixement' => $request->data_naixement,
            'telefon'        => $request->telefon,
        ]);

        // ── EVENT DE REGISTRE ──────────────────────────────────────────────
        // Dispara l'event Registered, que pot enviar un correu de verificació
        // si l'usuari implementa MustVerifyEmail (ara mateix no ho fa)
        event(new Registered($user));

        // ── LOGIN AUTOMÀTIC ────────────────────────────────────────────────
        // Autentiquem l'usuari automàticament just després de crear-lo
        // per no haver-lo de fer login manualment
        Auth::login($user);

        // ── REDIRECCIÓ ─────────────────────────────────────────────────────
        // Redirigim al dashboard (que a la seva vegada redirigirà a la vista de client)
        // absolute: false → genera una URL relativa
        return redirect(route('dashboard', absolute: false));
    }
}
