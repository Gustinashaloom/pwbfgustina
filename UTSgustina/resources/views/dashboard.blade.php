<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[.3em] text-slate-400">Dashboard</p>
                    <h1 class="mt-3 text-4xl font-semibold text-white">Profil Anda</h1>
                    <p class="mt-3 max-w-2xl text-slate-400">Lihat detail akun, perbarui informasi, dan akses kontrol role dari panel ini.</p>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 px-5 py-3 text-sm font-semibold text-white shadow-lg hover:opacity-95 transition">
                        Edit Profil
                    </a>
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-800 bg-slate-950/80 px-5 py-3 text-sm font-semibold text-slate-200 hover:bg-slate-900 transition">
                        Hapus Avatar
                    </a>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-3">
                <section class="rounded-[28px] border border-slate-800 bg-slate-950/90 p-6 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-center gap-4">
                        <div class="h-16 w-16 overflow-hidden rounded-full border border-slate-800 bg-slate-900">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1f2937&color=f8fafc&size=128" alt="Avatar" class="h-full w-full object-cover" />
                        </div>
                        <div>
                            <p class="text-xl font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-slate-400">{{ auth()->user()->nickname ?: auth()->user()->email }}</p>
                        </div>
                    </div>

                    <div class="mt-6 space-y-3">
                        <span class="inline-flex items-center rounded-full bg-orange-500 px-3 py-1 text-xs font-semibold uppercase tracking-[.16em] text-white">{{ ucfirst(auth()->user()->role ?? 'user') }}</span>
                        <div class="grid gap-3">
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-orange-500 via-orange-400 to-red-500 px-4 py-3 text-sm font-semibold text-white hover:opacity-95 transition">
                                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-white"></span>
                                Edit Profil
                            </a>
                            <button type="button" class="inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white border border-slate-700 hover:bg-slate-800 transition">
                                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-red-500"></span>
                                Hapus Avatar
                            </button>
                        </div>
                    </div>
                </section>

                <section class="rounded-[28px] border border-slate-800 bg-slate-950/90 p-6 shadow-2xl backdrop-blur-xl">
                    <div class="flex items-center justify-between gap-4">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-r from-violet-500 to-fuchsia-500 text-lg font-semibold text-white">F</span>
                        <span class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold uppercase tracking-[.18em] text-slate-300">Profil</span>
                    </div>

                    <div class="mt-6">
                        <p class="text-3xl font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="mt-1 text-sm text-slate-400">{{ auth()->user()->email }}</p>
                    </div>

                    <div class="mt-8 grid gap-4 sm:grid-cols-3">
                        <div class="space-y-1">
                            <p class="text-xs uppercase tracking-[.2em] text-slate-500">Nama</p>
                            <p class="text-sm font-semibold text-white">{{ auth()->user()->nickname }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs uppercase tracking-[.2em] text-slate-500">Telepon</p>
                            <p class="text-sm font-semibold text-white">{{ auth()->user()->phone ?: '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-xs uppercase tracking-[.2em] text-slate-500">Role</p>
                            <p class="text-sm font-semibold text-white">{{ ucfirst(auth()->user()->role ?? 'User') }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-[28px] border border-slate-800 bg-slate-950/90 p-6 shadow-2xl backdrop-blur-xl">
                    <h2 class="text-lg font-semibold text-white">Bio</h2>
                    <p class="mt-4 text-slate-400">{{ auth()->user()->bio ?? 'Belum ada bio. Tambahkan informasi singkat tentang diri Anda di halaman profil.' }}</p>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
