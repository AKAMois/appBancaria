<x-app-layout>
    <x-slot name="header">
        <h4 class="mb-0 text-white">Benvingut/da, {{ Auth::user()->name }}</h4>
    </x-slot>

    {{-- Mensajes flash que vienen del controlador con ->with('success', ...) o ->with('error', ...) --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Datos personales del cliente --}}
    <h5 class="mt-2 mb-2">Les meves dades</h5>
    <table class="table table-bordered bg-white" style="max-width:500px;">
        <tr><th>Nom</th><td>{{ Auth::user()->name }}</td></tr>
        <tr><th>Email</th><td>{{ Auth::user()->email }}</td></tr>
        <tr><th>DNI</th><td>{{ $client->dni }}</td></tr>
        <tr><th>Telèfon</th><td>{{ $client->telefon }}</td></tr>
        <tr><th>Data naix.</th><td>{{ \Carbon\Carbon::parse($client->data_naixement)->format('d/m/Y') }}</td></tr>
    </table>

    {{-- Cabecera de la sección de cuentas con botón para crear una nueva --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
        <h5 class="mb-0">Els meus comptes bancaris</h5>
        <a href="{{ route('comptes.create') }}" class="btn btn-sm text-white" style="background-color:#1b4332;">
            + Nou compte
        </a>
    </div>

    {{-- Tabla de cuentas bancarias del cliente --}}
    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>IBAN</th><th>Àlies</th><th>Tipus</th><th>Saldo</th><th>Accions</th></tr>
        </thead>
        <tbody>
            @forelse($comptes as $compte)
            <tr>
                <td><code>{{ $compte->iban }}</code></td>
                <td>{{ $compte->alias ?? '-' }}</td>
                <td>{{ $compte->tipusCompte->nom }}</td>
                <td><strong>{{ number_format($compte->saldo, 2) }} €</strong></td>
                <td>
                    <a href="{{ route('comptes.show', $compte) }}" class="btn btn-sm btn-secondary">Veure</a>

                    {{-- HTML no soporta DELETE en formularios, Laravel lo simula con el campo oculto _method --}}
                    <form action="{{ route('comptes.destroy', $compte) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Segur que vols eliminar aquest compte? Ha de tenir saldo 0.')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            {{-- @empty se ejecuta si $comptes está vacío --}}
            <tr>
                <td colspan="5" class="text-muted text-center">
                    No tens cap compte. <a href="{{ route('comptes.create') }}">Crea el teu primer compte!</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Últimos movimientos --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
        <h5 class="mb-0">Últims moviments</h5>
        <a href="{{ route('bizum.index') }}" class="btn btn-sm text-white" style="background-color:#1b4332;">Fer Bizum</a>
    </div>

    <table class="table table-bordered table-hover bg-white">
        <thead style="background-color:#1b4332; color:white;">
            <tr><th>Tipus</th><th>Amb qui</th><th>Quantitat</th><th>Data</th></tr>
        </thead>
        <tbody>
            {{-- Sacamos los IDs de las cuentas del cliente para saber si cada bizum es enviado o recibido --}}
            @php $idComptes = $comptes->pluck('id'); @endphp

            @forelse($bizums as $bizum)
                {{-- Si el origen es una cuenta del cliente, es un bizum ENVIADO --}}
                @php $esEnviat = $idComptes->contains($bizum->idCompteOrigen); @endphp
            <tr>
                <td>{{ $esEnviat ? 'Enviat' : 'Rebut' }}</td>
                <td>
                    {{-- Si es enviado mostramos el nombre del destinatario, si es recibido el remitente --}}
                    {{ $esEnviat
                        ? ($bizum->compteDesti->client->user->name ?? '-')
                        : ($bizum->CompteOrigen->client->user->name ?? '-') }}
                </td>
                {{-- Rojo si perdemos dinero (enviado), verde si ganamos (recibido) --}}
                <td style="color: {{ $esEnviat ? 'red' : 'green' }}">
                    {{ $esEnviat ? '-' : '+' }}{{ number_format($bizum->quantitat, 2) }} €
                </td>
                <td>{{ \Carbon\Carbon::parse($bizum->dataBizum)->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-muted text-center">No hi ha moviments encara.</td></tr>
            @endforelse
        </tbody>
    </table>

</x-app-layout>
