<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-lg border border-stone-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-800 hover:bg-stone-50 transition']) }}>
    {{ $slot }}
</button>
