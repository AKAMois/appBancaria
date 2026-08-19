<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Tipus de Comptes</h4>
    </x-slot>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mb-3">← Tornar</a>

    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>Nom</th><th>Descripció</th><th>Comptes</th><th>Accions</th></tr>
        </thead>
        <tbody>
            @forelse($tipusComptes as $tipus)
            <tr>
                <td>{{ $tipus->nom }}</td>
                <td>{{ $tipus->descripcio ?? '-' }}</td>
                {{-- comptes_count viene de withCount('comptes') en el controlador --}}
                <td>{{ $tipus->comptes_count }}</td>
                <td>
                    <a href="{{ route('admin.tipus-comptes.show', $tipus) }}" class="btn btn-sm btn-secondary">Detall</a>
                    <a href="{{ route('admin.tipus-comptes.edit', $tipus) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('admin.tipus-comptes.destroy', $tipus) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Segur?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted">No hi ha tipus.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-app-layout>
