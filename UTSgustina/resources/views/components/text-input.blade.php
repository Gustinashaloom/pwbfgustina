@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-950 text-slate-100 border border-slate-700 focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl shadow-sm']) }}>
