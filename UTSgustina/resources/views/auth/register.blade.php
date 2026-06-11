<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center">
            <p class="text-sm uppercase tracking-[.24em] text-slate-500">Mulai perjalanan Anda</p>
            <h1 class="mt-4 text-3xl font-semibold text-white">Buat Akun Baru</h1>
            <p class="mt-3 text-sm text-slate-400">Daftar untuk mengakses dashboard, profil, dan kontrol role admin.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <div class="space-y-4">
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="nickname" :value="__('Nickname')" />
                    <x-text-input id="nickname" class="block mt-1 w-full" type="text" name="nickname" :value="old('nickname')" required autocomplete="nickname" />
                    <x-input-error :messages="$errors->get('nickname')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Phone')" />
                    <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" required autocomplete="tel" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <x-primary-button class="w-full">
                    {{ __('Register') }}
                </x-primary-button>

                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-800 bg-white/5 px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 transition">
                    Sudah punya akun? Masuk
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
