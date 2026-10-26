<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Compte;
use App\Models\RegistreBizum;
use App\Models\TipusCompte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Este controlador gestiona las cuentas bancarias del cliente.
// Un cliente puede crear nuevas cuentas, ver el detalle de cada una y eliminarlas.
class CompteController extends Controller
{
    // Muestra el formulario para crear una nueva cuenta bancaria
    // URL: GET /comptes/crear
    public function create()
    {
        // Necesitamos los tipos de cuenta para el selector del formulario
        $tipusComptes = TipusCompte::all();

        return view('client.comptes.create', compact('tipusComptes'));
    }

    // Procesa el formulario y crea la nueva cuenta en la base de datos
    // URL: POST /comptes
    public function store(Request $request)
    {
        // Validamos los datos que llegan del formulario
        $request->validate([
            // exists:tipus_comptes,id → comprueba que el tipo elegido realmente existe en la BD
            'tipus_compte_id' => ['required', 'exists:tipus_comptes,id'],
            // nullable → el alias es opcional, el cliente puede dejarlo en blanco
            'alias'           => ['nullable', 'string', 'max:100'],
        ]);

        // Generamos el IBAN con el método privado de abajo
        $iban = $this->generateIban();

        // Creamos la cuenta asociada al cliente que está logueado
        // El saldo inicial siempre es 0, el cliente no puede ponerse dinero directamente
        $client = Auth::user()->client;

        Compte::create([
            'client_id'       => $client->id,
            'tipus_compte_id' => $request->tipus_compte_id,
            'iban'            => $iban,
            'alias'           => $request->alias,
            'saldo'           => 0.00,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Compte creat correctament! IBAN: ' . $iban);
    }

    // Muestra el detalle de una cuenta y su historial de movimientos
    // URL: GET /comptes/{compte}
    // $compte → Laravel lo busca automáticamente en la BD por el ID de la URL (Route Model Binding)
    public function show(Compte $compte)
    {
        // Comprobamos que esta cuenta sea del cliente que está logueado.
        // Sin esta comprobación, cualquiera podría cambiar el número en la URL
        // y ver las cuentas de otros clientes.
        $client = Auth::user()->client;

        if ($compte->client_id !== $client->id) {
            abort(403, 'No tens permís per veure aquest compte.');
        }

        $compte->load('tipusCompte');

        // Buscamos todos los movimientos de esta cuenta (los que envió y los que recibió)
        $bizums = RegistreBizum::with(['CompteOrigen.client.user', 'compteDesti.client.user'])
            ->where('idCompteOrigen', $compte->id)
            ->orWhere('idCompteDesti', $compte->id)
            ->orderBy('dataBizum', 'desc')
            ->get();

        return view('client.comptes.show', compact('compte', 'bizums'));
    }

    // Elimina una cuenta bancaria del cliente
    // URL: DELETE /comptes/{compte}
    public function destroy(Compte $compte)
    {
        // Mismo control de seguridad que en show(): la cuenta tiene que ser suya
        $client = Auth::user()->client;

        if ($compte->client_id !== $client->id) {
            abort(403, 'No pots eliminar aquest compte.');
        }

        // No se puede eliminar una cuenta que todavía tiene dinero
        if ($compte->saldo > 0) {
            return redirect()->route('comptes.show', $compte)
                ->with('error', 'No pots eliminar un compte amb saldo. El saldo és: ' . number_format($compte->saldo, 2) . ' €');
        }

        $compte->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Compte eliminat correctament.');
    }

    // Genera un IBAN español único y lo devuelve como texto
    // Es privado porque solo lo usamos dentro de este controlador
    private function generateIban(): string
    {
        // El do-while garantiza que se ejecuta al menos una vez.
        // Si el IBAN generado ya existe en la BD, vuelve a intentarlo.
        // En la práctica nunca se repetirá, pero es buena práctica comprobarlo.
        do {
            // random_int() es más seguro que rand() porque usa el generador
            // criptográfico del sistema operativo para mayor aleatoriedad
            $iban = 'ES' . random_int(10, 99)
                . ' ' . random_int(1000, 9999)
                . ' ' . random_int(1000, 9999)
                . ' ' . random_int(10, 99) . random_int(10000, 99999) . random_int(10000, 99999);
        } while (Compte::where('iban', $iban)->exists());

        return $iban;
    }
}
