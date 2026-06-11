<x-filament::page>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-xl sm:rounded-2xl border border-[#e2e8f0] p-6 text-gray-900 dark:text-gray-100">
            <h2 class="text-2xl font-bold">Profil Saya</h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Perbarui data akun, nama panggilan, dan nomor telepon Anda.</p>
        </div>

        <div class="grid gap-6">
            <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-xl sm:rounded-2xl border border-[#e2e8f0] p-6 text-gray-900 dark:text-gray-100">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-white dark:bg-gray-900 overflow-hidden shadow-xl sm:rounded-2xl border border-[#e2e8f0] p-6 text-gray-900 dark:text-gray-100">
                @include('profile.partials.update-password-form')
            </div>
        </div>
    </div>
</x-filament::page>
