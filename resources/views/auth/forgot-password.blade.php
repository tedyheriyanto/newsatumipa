<x-guest-layout>
    <title>Satu MIPA | Lupa Password</title>
    <x-auth-card>
        <x-slot name="logo" justify>
            <div class="d-flex justify-content-start align-items-center gap-2 p-4">
                <img src="{{ asset('Icons/logo.png') }}" alt="">
                <p class="h1 mb-0 text-black fw-bolder">SATU<span class="text-info">MIPA</span> </p>
            </div>
        </x-slot>
        <x-auth-session-status class="mb-4 text-success" :status="session('status')" />
        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <p style="background-color: khaki; border-radius: 0.5em;">
                Masukkan email anda untuk mengirimkan link perubahan email
            </p>
            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" name="email" class="block mt-1 w-full" type="email" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-primary-button>
                    {{ __('Kirim Link') }}
                </x-primary-button>
            </div>
        </form>
    </x-auth-card>


</x-guest-layout>