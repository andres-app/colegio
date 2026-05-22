<header class="sticky top-0 z-30 border-b border-white/70 bg-[#F5F7FA]/85 backdrop-blur-xl">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400"><?= e(COLEGIO_NOMBRE) ?></p>
            <h1 class="mt-1 text-2xl font-black tracking-tight text-slate-950"><?= e($titulo ?? 'Panel') ?></h1>
        </div>

        <div class="hidden min-w-0 flex-1 justify-center md:flex">
            <div class="relative w-full max-w-md">
                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">⌕</span>
                <input type="search" placeholder="Buscar en el sistema..." class="h-11 w-full rounded-2xl border border-slate-200 bg-white pl-10 pr-4 text-sm outline-none transition focus:border-brand-800 focus:ring-4 focus:ring-brand-900/10">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <div class="hidden rounded-2xl border border-slate-200 bg-white px-3 py-2 text-right shadow-sm sm:block">
                <p class="text-xs font-semibold text-slate-400">Año académico</p>
                <p class="text-sm font-black text-slate-900"><?= date('Y') ?></p>
            </div>
            <a href="<?= url('logout') ?>" class="rounded-2xl bg-slate-950 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-brand-900">Salir</a>
        </div>
    </div>
</header>
