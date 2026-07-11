@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-700 bg-slate-900/90 text-slate-100 focus:border-cyan-500 focus:ring-cyan-500 rounded-3xl shadow-sm shadow-slate-950/40']) }}>
