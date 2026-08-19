<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Comptes Bancaris</h4>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">← Tornar</a>

    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>IBAN</th><th>Àlies</th><th>Client</th><th>Tipus</th><th>Saldo</th><th>Accions</th></tr>
        </thead>
        <tbody>
            @forelse($comptes as $compte)
            <tr>
                <td><code>{{ $compte->iban }}</code></td>
                <td>{{ $compte->alias ?? '-' }}</td>
                {{-- Accedemos al nombre del propietario navegando por las relaciones --}}
                <td>{{ $compte->client->user->name }}</td>
                <td>{{ $compte->tipusCompte->nom }}</td>
                <td>{{ number_format($compte->saldo, 2) }} €</td>
                <td>
                    <a href="{{ route('admin.comptes.show', $compte) }}" class="btn btn-sm btn-secondary">Detall</a>
                    <a href="{{ route('admin.comptes.edit', $compte) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('admin.comptes.destroy', $compte) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Segur?')">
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
</x-app-layout>
