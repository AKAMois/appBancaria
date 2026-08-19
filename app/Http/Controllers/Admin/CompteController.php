<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Compte;
use App\Models\RegistreBizum;
use App\Models\TipusCompte;
use Illuminate\Http\Request;

// Este controlador permite al administrador gestionar las cuentas bancarias.
// Puede verlas, editar el alias/saldo/tipo y eliminarlas.
class CompteController extends Controller
{
    // Lista todas las cuentas bancarias
    // URL: GET /admin/comptes
    public function index()
    {
        // Cargamos las relaciones necesarias para mostrar en la tabla:
        // client.user → para mostrar el nombre del propietario
        // tipusCompte → para mostrar el tipo de cuenta
        $comptes = Compte::with(['client.user', 'tipusCompte'])->get();

        return view('admin.comptes.index', compact('comptes'));
    }

    // Muestra el detalle de una cuenta con sus movimientos
    // URL: GET /admin/comptes/{compte}
    public function show(Compte $compte)
    {
        $compte->load(['client.user', 'tipusCompte']);

        // Buscamos todos los bizums en los que participó esta cuenta
        $bizums = RegistreBizum::with(['CompteOrigen.client.user', 'compteDesti.client.user'])
            ->where('idCompteOrigen', $compte->id)
            ->orWhere('idCompteDesti', $compte->id)
            ->orderBy('dataBizum', 'desc')
            ->get();

        return view('admin.comptes.show', compact('compte', 'bizums'));
    }

    // Muestra el formulario para editar una cuenta
    // URL: GET /admin/comptes/{compte}/edit
    public function edit(Compte $compte)
    {
        // Necesitamos los tipos para el selector del formulario
        $tipusComptes = TipusCompte::all();

        return view('admin.comptes.edit', compact('compte', 'tipusComptes'));
    }

    // Guarda los cambios de la cuenta
    // URL: PATCH /admin/comptes/{compte}
    public function update(Request $request, Compte $compte)
    {
        $request->validate([
            'alias'           => ['nullable', 'string', 'max:100'],
            'saldo'           => ['required', 'numeric', 'min:0'],
            'tipus_compte_id' => ['required', 'exists:tipus_comptes,id'],
        ]);

        // El IBAN no se puede editar, por eso usamos only() para filtrar los campos
        $compte->update($request->only(['alias', 'saldo', 'tipus_compte_id']));

        return redirect()->route('admin.comptes.index')
            ->with('success', 'Compte actualitzat correctament.');
    }

    // Elimina una cuenta bancaria
    // URL: DELETE /admin/comptes/{compte}
    public function destroy(Compte $compte)
    {
        $compte->delete();

        return redirect()->route('admin.comptes.index')
            ->with('success', 'Compte eliminat correctament.');
    }
}
