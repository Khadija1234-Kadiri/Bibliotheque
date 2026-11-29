<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-lg bg-[#253746] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1b2934] transition']) }}>
    {{ $slot }}
</button>
