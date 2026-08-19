<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Compte;
use App\Models\RegistreBizum;
use App\Models\TipusCompte;
use Illuminate\Support\Facades\Auth;

// Este controlador gestiona las dos páginas principales de la app:
// - Si el usuario es admin, lo redirigimos al panel de administración
// - Si es un cliente normal, le mostramos su dashboard con sus cuentas y movimientos
class DashboardController extends Controller
{
    // Se ejecuta cuando alguien accede a GET /dashboard
    public function index()
    {
        // Comprobamos si quien está navegando es el administrador
        if (Auth::user()->email === 'admin@admin.cat') {
            return redirect()->route('admin.dashboard');
        }

        // Si llegamos aquí es un cliente normal
        $client = Auth::user()->client;

        // Cargamos sus cuentas junto con el tipo de cada una en una sola consulta.
        // Si no usáramos with(), Laravel haría una consulta extra por cada cuenta
        // para obtener el tipo → eso se llama problema N+1 y es ineficiente.
        $comptes = $client->comptes()->with('tipusCompte')->get();

        // Sacamos solo los IDs de las cuentas para poder filtrar los bizums
        $idComptes = $comptes->pluck('id');

        // Buscamos los últimos 10 movimientos del cliente (enviados o recibidos)
        // La función anónima agrupa las condiciones OR en paréntesis correctamente
        $bizums = RegistreBizum::with(['CompteOrigen.client.user', 'compteDesti.client.user'])
            ->where(function ($q) use ($idComptes) {
                // use($idComptes) → necesitamos pasar la variable al interior de la función anónima
                $q->whereIn('idCompteOrigen', $idComptes)
                  ->orWhereIn('idCompteDesti', $idComptes);
            })
            ->orderBy('dataBizum', 'desc')
            ->take(10)
            ->get();

        // compact() crea el array de variables que enviamos a la vista
        return view('client.dashboard', compact('client', 'comptes', 'bizums'));
    }

    // Se ejecuta cuando alguien accede a GET /admin/
    public function adminIndex()
    {
        // Cargamos todos los datos para las 4 secciones del dashboard de admin
        $clients     = Client::with('user')->get();
        $comptes     = Compte::with(['client.user', 'tipusCompte'])->get();

        // withCount('comptes') añade el atributo $tipus->comptes_count
        // para saber cuántas cuentas tiene cada tipo sin cargarlas todas
        $tipusComptes = TipusCompte::withCount('comptes')->get();

        $bizums = RegistreBizum::with(['CompteOrigen.client.user', 'compteDesti.client.user'])
            ->orderBy('dataBizum', 'desc')
            ->get();

        return view('admin.dashboard', compact('clients', 'comptes', 'tipusComptes', 'bizums'));
    }
}
