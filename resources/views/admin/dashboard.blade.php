<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Panell d'Administrador</h4>
    </x-slot>

    {{-- Mensajes flash --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- 1. Clientes --}}
    <h5 class="mt-4 mb-2">Clients</h5>
    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr>
                <th>Nom</th><th>Email</th><th>DNI</th><th>Telèfon</th><th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $client)
            <tr>
                <td>{{ $client->user->name }}</td>
                <td>{{ $client->user->email }}</td>
                <td>{{ $client->dni }}</td>
                <td>{{ $client->telefon }}</td>
                <td>
                    <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-sm btn-secondary">Detall</a>
                    <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm btn-warning">Editar</a>
                    {{-- @method('DELETE') porque HTML no soporta DELETE desde formularios --}}
                    <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Eliminar client?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-muted">No hi ha clients.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- 2. Tipos de cuenta --}}
    <h5 class="mt-4 mb-2">Tipus de Comptes</h5>
    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>Nom</th><th>Descripció</th><th>Accions</th></tr>
        </thead>
        <tbody>
            @forelse($tipusComptes as $tipus)
            <tr>
                <td>{{ $tipus->nom }}</td>
                <td>{{ $tipus->descripcio ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.tipus-comptes.show', $tipus) }}" class="btn btn-sm btn-secondary">Detall</a>
                    <a href="{{ route('admin.tipus-comptes.edit', $tipus) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('admin.tipus-comptes.destroy', $tipus) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Eliminar tipus?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-muted">No hi ha tipus.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- 3. Cuentas bancarias --}}
    <h5 class="mt-4 mb-2">Comptes Bancaris</h5>
    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>IBAN</th><th>Àlies</th><th>Client</th><th>Tipus</th><th>Saldo</th><th>Accions</th></tr>
        </thead>
        <tbody>
            @forelse($comptes as $compte)
            <tr>
                <td><code>{{ $compte->iban }}</code></td>
                <td>{{ $compte->alias ?? '-' }}</td>
                <td>{{ $compte->client->user->name }}</td>
                <td>{{ $compte->tipusCompte->nom }}</td>
                <td>{{ number_format($compte->saldo, 2) }} €</td>
                <td>
                    <a href="{{ route('admin.comptes.show', $compte) }}" class="btn btn-sm btn-secondary">Detall</a>
                    <a href="{{ route('admin.comptes.edit', $compte) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('admin.comptes.destroy', $compte) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Eliminar compte?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-muted">No hi ha comptes.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- 4. Bizums --}}
    <h5 class="mt-4 mb-2">Bizums entre Clients</h5>
    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>Origen</th><th>Destí</th><th>Quantitat</th><th>Data</th><th>Accions</th></tr>
        </thead>
        <tbody>
            @forelse($bizums as $bizum)
            <tr>
                <td>{{ $bizum->CompteOrigen->client->user->name ?? '-' }}</td>
                <td>{{ $bizum->compteDesti->client->user->name ?? '-' }}</td>
                <td>{{ number_format($bizum->quantitat, 2) }} €</td>
                <td>{{ \Carbon\Carbon::parse($bizum->dataBizum)->format('d/m/Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.bizums.destroy', $bizum) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Eliminar registre?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-muted">No hi ha bizums.</td></tr>
            @endforelse
        </tbody>
    </table>

</x-app-layout>
