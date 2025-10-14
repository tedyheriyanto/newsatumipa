<x-guest-layout>
    <title>Satu MIPA | Ubah Password</title>
    <x-auth-card>
        <x-slot name="logo" justify>
            <div class="d-flex justify-content-start align-items-center gap-2 p-4">
                <img src="{{ asset('Icons/logo.png') }}" alt="">
                <p class="h1 mb-0 text-black fw-bolder">SATU<span class="text-info">MIPA</span> </p>
            </div>
        </x-slot>
        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <p style="background-color: khaki; border-radius: 0.5em;">
                Masukkan password baru anda
            </p>
            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required disabled />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />

                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Reset Password') }}
                </x-primary-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>