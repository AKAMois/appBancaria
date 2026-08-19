<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Compte;
use App\Models\RegistreBizum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Este controlador gestiona los bizums del cliente.
// Permite ver los últimos movimientos y hacer nuevas transferencias.
class BizumController extends Controller
{
    // Muestra el formulario de bizum y los últimos 10 movimientos del cliente
    // URL: GET /bizum
    public function index()
    {
        $client  = Auth::user()->client;
        $comptes = $client->comptes()->with('tipusCompte')->get();

        // Sacamos los IDs de sus cuentas para filtrar los bizums
        $idComptes = $comptes->pluck('id');

        // Buscamos los últimos 10 movimientos, tanto enviados como recibidos
        $bizums = RegistreBizum::with(['CompteOrigen.client.user', 'compteDesti.client.user'])
            ->where(function ($q) use ($idComptes) {
                // use($idComptes) → necesario para usar la variable dentro de la función anónima
                $q->whereIn('idCompteOrigen', $idComptes)
                  ->orWhereIn('idCompteDesti', $idComptes);
            })
            ->orderBy('dataBizum', 'desc')
            ->take(10)
            ->get();

        return view('client.bizum.index', compact('client', 'comptes', 'bizums'));
    }

    // Procesa el envío de un bizum
    // URL: POST /bizum
    public function store(Request $request)
    {
        $client = Auth::user()->client;

        // Validamos los datos del formulario
        $request->validate([
            'compte_origen_id' => ['required', 'exists:comptes,id'],
            'iban_desti'       => ['required', 'string', 'max:34'],
            // min:0.01 → tiene que ser un importe positivo, no cero ni negativo
            'quantitat'        => ['required', 'numeric', 'min:0.01'],
        ]);

        // Comprobamos que la cuenta origen sea del cliente logueado.
        // Sin esto, alguien podría enviar dinero desde la cuenta de otro.
        $compteOrigen = Compte::find($request->compte_origen_id);

        if ($compteOrigen->client_id !== $client->id) {
            return back()->withErrors(['compte_origen_id' => 'El compte no és teu.']);
        }

        // Buscamos la cuenta destino por su IBAN
        $compteDesti = Compte::where('iban', $request->iban_desti)->first();

        if (!$compteDesti) {
            return back()->withErrors(['iban_desti' => 'No s\'ha trobat cap compte amb aquest IBAN.']);
        }

        // No tiene sentido enviarse un bizum a uno mismo
        if ($compteDesti->client_id === $client->id) {
            return back()->withErrors(['iban_desti' => 'No pots enviar-te un bizum a tu mateix.']);
        }

        // Comprobamos que haya saldo suficiente
        if ($compteOrigen->saldo < $request->quantitat) {
            return back()->withErrors(['quantitat' => 'Saldo insuficient.']);
        }

        // Ejecutamos las 3 operaciones dentro de una transacción.
        // Si cualquiera de ellas falla, las demás se deshacen automáticamente.
        // Esto evita que el dinero salga de una cuenta pero no llegue a la otra.
        DB::transaction(function () use ($compteOrigen, $compteDesti, $request) {
            // Restamos el dinero de la cuenta origen
            $compteOrigen->decrement('saldo', $request->quantitat);

            // Sumamos el dinero a la cuenta destino
            $compteDesti->increment('saldo', $request->quantitat);

            // Guardamos el registro del movimiento en la BD
            RegistreBizum::create([
                'idCompteOrigen' => $compteOrigen->id,
                'idCompteDesti'  => $compteDesti->id,
                'dataBizum'      => now(),
                'quantitat'      => $request->quantitat,
            ]);
        });

        return redirect()->route('bizum.index')->with('success', 'Bizum enviat correctament!');
    }
}
