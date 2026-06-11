<x-guest-layout>
    <div class="text-center space-y-8">
        <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-sm font-semibold tracking-wide uppercase">
            Aplikasi RBAC
        </div>

        <div class="space-y-4">
            <h1 class="text-4xl font-semibold text-gray-900 dark:text-gray-100 sm:text-5xl">Selamat datang di aplikasi RBAC</h1>
            <p class="mx-auto max-w-2xl text-base text-gray-600 dark:text-gray-300">Kelola pengguna, peran, dan profil dengan akses terkontrol. Pilih masuk atau daftar untuk mulai menggunakan dashboard.</p>
        </div>
    </div>

    <div class="mt-10 max-w-xl mx-auto bg-white dark:bg-gray-900/90 border border-[#e2e8f0] dark:border-gray-800 rounded-3xl shadow-xl p-8">
        <div class="space-y-4">
            @auth
                <p class="text-sm text-gray-600 dark:text-gray-400">Anda sudah masuk. Klik tombol di bawah untuk membuka dashboard.</p>
                <a href="{{ route('dashboard') }}" class="inline-flex w-full justify-center rounded-2xl border border-transparent bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-xl transition hover:bg-indigo-700">
                    Buka Dashboard
                </a>
            @else
                <p class="text-sm text-gray-600 dark:text-gray-400">Pilih salah satu untuk melanjutkan.</p>
                <div class="grid gap-4">
                    <a href="{{ route('login') }}" class="inline-flex w-full justify-center rounded-2xl border border-transparent bg-indigo-600 px-6 py-3 text-base font-semibold text-white shadow-xl transition hover:bg-indigo-700">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex w-full justify-center rounded-2xl border border-indigo-600 bg-white px-6 py-3 text-base font-semibold text-indigo-600 shadow-sm transition hover:bg-indigo-50">
                            Daftar
                        </a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</x-guest-layout>
