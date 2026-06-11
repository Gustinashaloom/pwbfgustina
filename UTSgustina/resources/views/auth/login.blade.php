<x-guest-layout>
    <div class="space-y-8">
        <div class="text-center">
            <p class="text-sm uppercase tracking-[.24em] text-slate-500">Selamat datang kembali</p>
            <h1 class="mt-4 text-3xl font-semibold text-white">Masuk ke Akun Anda</h1>
            <p class="mt-3 text-sm text-slate-400">Masukkan email dan password untuk melanjutkan ke dashboard.</p>
        </div>

        <div class="space-y-6">
            <x-auth-session-status class="rounded-3xl bg-emerald-500/10 border border-emerald-400/20 p-4 text-sm text-emerald-200" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="space-y-4">
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-300">
                        <input id="remember_me" type="checkbox" class="rounded border-slate-700 bg-slate-950 text-indigo-500 shadow-sm focus:ring-indigo-500" name="remember">
                        {{ __('Remember me') }}
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-slate-300 hover:text-white" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <div class="flex flex-col gap-3">
                    <x-primary-button class="w-full">
                        {{ __('Log in') }}
                    </x-primary-button>

                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-800 bg-white/5 px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 transition">
                        Belum punya akun? Daftar
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
