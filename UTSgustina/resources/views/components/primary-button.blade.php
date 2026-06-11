<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-3 rounded-2xl font-semibold text-sm uppercase tracking-widest text-white border border-transparent bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 hover:from-orange-600 hover:via-orange-500 hover:to-amber-500 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 focus:ring-offset-slate-950 active:scale-[.99] transition ease-in-out duration-150 shadow-lg']) }}>
    {{ $slot }}
</button>
