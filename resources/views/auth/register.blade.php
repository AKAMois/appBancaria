<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" :class="$errors->get('name') ? 'is-invalid' : ''" required
                autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <!-- Email Address -->
        <div class="mt-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" :class="$errors->get('email') ? 'is-invalid' : ''" required
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="mt-3">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" type="password" name="password" :class="$errors->get('password') ? 'is-invalid' : ''" required
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-3">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" type="password" name="password_confirmation" :class="$errors->get('password_confirmation') ? 'is-invalid' : ''"
                required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>
        <!-- Camp DNI del client -->
        <div class="mb-3">
            <label for="dni" class="form-label">DNI</label>
            <input type="text" class="form-control @error('dni') is-invalid @enderror" id="dni" name="dni"
                value="{{ old('dni') }}" required>
            @error('dni')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Camp data de naixement del client -->
        <div class="mb-3">
            <label for="data_naixement" class="form-label">Data de Naixement</label>
            <input type="date" class="form-control @error('data_naixement') is-invalid @enderror" id="data_naixement"
                name="data_naixement" value="{{ old('data_naixement') }}" required>
            @error('data_naixement')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Camp telèfon del client -->
        <div class="mb-3">
            <label for="telefon" class="form-label">Telèfon</label>
            <input type="text" class="form-control @error('telefon') is-invalid @enderror" id="telefon"
                name="telefon" value="{{ old('telefon') }}" required>
            @error('telefon')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="text-end mt-3">
            <a class="text-secondary" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
