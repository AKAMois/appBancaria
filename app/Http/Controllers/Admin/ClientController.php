<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

// Este controlador permite al administrador gestionar los clientes.
// Puede verlos, editarlos y eliminarlos, pero NO crearlos
// (los clientes se crean ellos mismos al registrarse).
class ClientController extends Controller
{
    // Lista todos los clientes
    // URL: GET /admin/clients
    public function index()
    {
        // with('user') → carga el usuario de cada cliente en una sola consulta
        // Sin esto, acceder a $client->user dentro de la vista haría una consulta extra por cada cliente
        $clients = Client::with('user')->get();

        return view('admin.clients.index', compact('clients'));
    }

    // Muestra el detalle completo de un cliente
    // URL: GET /admin/clients/{client}
    // $client → Laravel lo busca automáticamente en la BD por el ID (Route Model Binding)
    public function show(Client $client)
    {
        // load() es como with() pero para un modelo ya cargado.
        // Cargamos el usuario y también sus cuentas con el tipo de cada una.
        $client->load(['user', 'comptes.tipusCompte']);

        return view('admin.clients.show', compact('client'));
    }

    // Muestra el formulario de edición de un cliente
    // URL: GET /admin/clients/{client}/edit
    public function edit(Client $client)
    {
        $client->load('user');

        return view('admin.clients.edit', compact('client'));
    }

    // Guarda los cambios del formulario de edición
    // URL: PATCH /admin/clients/{client}
    public function update(Request $request, Client $client)
    {
        $request->validate([
            'dni' => [
                'required', 'string', 'max:9',
                // El DNI tiene que ser único en la tabla, pero ignorando
                // el propio registro del cliente para que no falle al guardar el mismo valor
                'unique:clients,dni,' . $client->id
            ],
            'data_naixement' => ['required', 'date'],
            'telefon'        => ['required', 'string', 'max:15'],
        ]);

        // only() filtra el $request para coger solo los campos que queremos modificar.
        // Así evitamos que se puedan cambiar campos como user_id de forma maliciosa.
        $client->update($request->only(['dni', 'data_naixement', 'telefon']));

        // with('success', ...) → envía un mensaje flash que solo dura una petición
        return redirect()->route('admin.clients.index')
            ->with('success', 'Client actualitzat correctament.');
    }

    // Elimina un cliente y su usuario asociado
    // URL: DELETE /admin/clients/{client}
    public function destroy(Client $client)
    {
        // Guardamos la referencia al usuario antes de borrar el cliente,
        // porque después ya no podríamos acceder a $client->user
        $user = $client->user;

        $client->delete();
        $user->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Client eliminat correctament.');
    }
}
