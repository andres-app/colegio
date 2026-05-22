<section class="space-y-5">
    <div class="rounded-[2rem] bg-white p-5 shadow-sm">
        <h2 class="text-2xl font-black tracking-tight text-slate-950">Roles</h2>
        <p class="mt-1 text-sm text-slate-500">Roles base del sistema escolar.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        <?php foreach (($roles ?? []) as $rol): ?>
            <article class="rounded-[1.75rem] border border-white bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-lg font-black text-slate-950"><?= e($rol['nombre']) ?></p>
                        <p class="mt-1 text-xs font-bold uppercase tracking-wide text-slate-400"><?= e($rol['codigo']) ?></p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-black text-slate-600"><?= e($rol['estado']) ?></span>
                </div>
                <p class="mt-4 text-sm leading-6 text-slate-500"><?= e($rol['descripcion'] ?? 'Sin descripción') ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
