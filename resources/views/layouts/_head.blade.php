<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    /* Thème BiblioTech (maquettes). Pour changer une couleur : modifier ici. */
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    navy:  '#2F4052',   /* couleur principale */
                    ink:   '#171C21',   /* texte et bandeau sombre */
                    cream: '#F8F5EE',   /* fond des pages */
                    terra: '#C85A32',   /* accent (grands titres, onglet actif) */
                    line:  '#E6E1D6',   /* bordures */
                    muted: '#5E666E',
                },
                fontFamily: {
                    sans:    ['Inter', 'system-ui', 'sans-serif'],
                    display: ['"Space Grotesk"', 'Inter', 'sans-serif'],
                    mono:    ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                },
            },
        },
    };
</script>
<style type="text/tailwindcss">
    @layer components {
        .card      { @apply rounded-lg border border-line bg-white; }
        .btn       { @apply inline-flex items-center justify-center rounded-lg border px-4 py-2.5 text-sm font-semibold transition cursor-pointer; }
        .btn-sm    { @apply px-3 py-1.5 text-xs; }
        .btn-primary { @apply border-navy bg-navy text-white hover:bg-[#233140]; }
        .btn-outline { @apply border-navy bg-white text-navy hover:bg-stone-50; }
        .btn-light   { @apply border-white bg-white text-navy hover:bg-stone-100; }
        .btn-ghost   { @apply border-[#8FA0B0] bg-transparent text-white hover:bg-white/10; }
        .btn-danger  { @apply border-[#E13648] bg-[#FDECEE] text-[#C22A3B] hover:bg-[#FBD9DE]; }
        .field     { @apply w-full rounded-lg border border-[#8A949B] bg-white px-3 py-2.5 text-sm text-ink placeholder:text-muted focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20; }
        .label     { @apply mb-1.5 block text-sm font-medium text-ink; }
        .err       { @apply mt-1 text-xs text-[#B4232F]; }
        .eyebrow   { @apply font-mono text-xs uppercase tracking-wider text-muted; }
        .badge     { @apply inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold; }
        .badge-ok  { @apply badge bg-[#E4F3EB] text-[#0F6B41]; }
        .badge-off { @apply badge bg-[#EEF0F1] text-muted; }
        .badge-dot::before { content: ''; @apply h-1.5 w-1.5 rounded-full bg-current; }
        .badge-admin  { @apply badge bg-navy text-white; }
        .badge-member { @apply badge bg-[#EEF0F1] text-navy; }
        .cover     { @apply flex items-end rounded-lg p-4 font-display text-xl font-bold text-white; }
        .th        { @apply py-3 pr-4 text-left text-sm font-semibold text-ink; }
        .td        { @apply py-3.5 pr-4 text-sm; }
    }
</style>
