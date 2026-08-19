<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegistreBizum;

// Este controlador permite al administrador ver y eliminar registros de bizum.
// Importante: eliminar un bizum NO revierte el dinero, solo borra el registro del historial.
class BizumController extends Controller
{
    // Lista todos los bizums de todos los clientes
    // URL: GET /admin/bizums
    public function index()
    {
        // Cargamos las relaciones para poder mostrar los nombres en la tabla.
        // CompteOrigen.client.user → cuenta que envió → cliente → usuario (nombre)
        // compteDesti.client.user  → cuenta que recibió → cliente → usuario (nombre)
        $bizums = RegistreBizum::with(['CompteOrigen.client.user', 'compteDesti.client.user'])
            ->orderBy('dataBizum', 'desc')
            ->get();

        return view('admin.bizums.index', compact('bizums'));
    }

    // Elimina un registro de bizum del historial
    // URL: DELETE /admin/bizums/{bizum}
    public function destroy(RegistreBizum $bizum)
    {
        $bizum->delete();

        return redirect()->route('admin.bizums.index')
            ->with('success', 'Registre de bizum eliminat.');
    }
}
