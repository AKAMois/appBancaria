<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipusCompte;
use Illuminate\Http\Request;

// Este controlador gestiona los tipos de cuenta (Estalvi, Corrent, Inversions).
// El admin puede editarlos y eliminarlos, siempre que no haya cuentas usando ese tipo.
class TipusCompteController extends Controller
{
    // Lista todos los tipos de cuenta
    // URL: GET /admin/tipus-comptes
    public function index()
    {
        // withCount('comptes') añade $tipus->comptes_count a cada objeto.
        // Es más eficiente que cargar todas las cuentas solo para contar cuántas hay.
        $tipusComptes = TipusCompte::withCount('comptes')->get();

        return view('admin.tipus_comptes.index', compact('tipusComptes'));
    }

    // Muestra el detalle de un tipo y las cuentas que lo usan
    // URL: GET /admin/tipus-comptes/{tipusCompte}
    public function show(TipusCompte $tipusCompte)
    {
        // Cargamos las cuentas de ese tipo y, por cada cuenta, su cliente y usuario
        $tipusCompte->load('comptes.client.user');

        return view('admin.tipus_comptes.show', compact('tipusCompte'));
    }

    // Muestra el formulario de edición
    // URL: GET /admin/tipus-comptes/{tipusCompte}/edit
    public function edit(TipusCompte $tipusCompte)
    {
        return view('admin.tipus_comptes.edit', compact('tipusCompte'));
    }

    // Guarda los cambios del tipo de cuenta
    // URL: PATCH /admin/tipus-comptes/{tipusCompte}
    public function update(Request $request, TipusCompte $tipusCompte)
    {
        $request->validate([
            'nom'        => ['required', 'string', 'max:100'],
            'descripcio' => ['nullable', 'string', 'max:255'],
        ]);

        $tipusCompte->update($request->only(['nom', 'descripcio']));

        return redirect()->route('admin.tipus-comptes.index')
            ->with('success', 'Tipus de compte actualitzat correctament.');
    }

    // Elimina un tipo de cuenta si no tiene cuentas asociadas
    // URL: DELETE /admin/tipus-comptes/{tipusCompte}
    public function destroy(TipusCompte $tipusCompte)
    {
        // Si hay cuentas usando este tipo no podemos borrarlo,
        // porque esas cuentas quedarían sin tipo (violación de integridad referencial)
        if ($tipusCompte->comptes()->count() > 0) {
            return redirect()->route('admin.tipus-comptes.index')
                ->with('error', 'No es pot eliminar un tipus amb comptes associats.');
        }

        $tipusCompte->delete();

        return redirect()->route('admin.tipus-comptes.index')
            ->with('success', 'Tipus de compte eliminat correctament.');
    }
}
