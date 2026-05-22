<section class="space-y-6">
    <div class="rounded-[2rem] bg-slate-950 p-6 text-white shadow-premium">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-white/50">Panel gerencial</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight">Bienvenido, <?= e(Auth::user()['nombre'] ?? 'Usuario') ?></h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-white/60">Esta es la base inicial del sistema. Desde aquí se conectarán los módulos escolares por fase.</p>
            </div>
            <div class="rounded-3xl bg-white/10 px-4 py-3 text-sm font-bold text-white/80">
                <?= e(Auth::user()['rol_nombre'] ?? '') ?>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php
        $cards = [
            ['label' => 'Estudiantes', 'value' => $resumen['estudiantes'] ?? 0, 'hint' => 'Registrados', 'icon' => '🎓'],
            ['label' => 'Docentes', 'value' => $resumen['docentes'] ?? 0, 'hint' => 'Activos', 'icon' => '👩‍🏫'],
            ['label' => 'Usuarios', 'value' => $resumen['usuarios'] ?? 0, 'hint' => 'Cuentas del sistema', 'icon' => '👥'],
            ['label' => 'Módulos', 'value' => $resumen['modulos'] ?? 0, 'hint' => 'Configurados', 'icon' => '🧩'],
        ];
        ?>
        <?php foreach ($cards as $card): ?>
            <article class="rounded-[1.75rem] border border-white bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-premium">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-slate-500"><?= e($card['label']) ?></p>
                        <p class="mt-2 text-4xl font-black tracking-tight text-slate-950"><?= number_format((int)$card['value']) ?></p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-xl"><?= $card['icon'] ?></div>
                </div>
                <p class="mt-4 text-sm font-semibold text-slate-400"><?= e($card['hint']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-[1.1fr_.9fr]">
        <section class="rounded-[2rem] border border-white bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-black text-slate-950">Ruta de implementación</h3>
                    <p class="mt-1 text-sm text-slate-500">Base del proyecto lista para crecer por fases.</p>
                </div>
            </div>

            <div class="mt-6 space-y-3">
                <?php foreach (['Núcleo: login, sesión, router y permisos', 'Configuración escolar: grados, secciones y periodos', 'Personas: estudiantes, apoderados y docentes', 'Operación: matrícula, asistencia y notas'] as $i => $item): ?>
                    <div class="flex items-center gap-3 rounded-2xl bg-slate-50 p-4">
                        <div class="grid h-9 w-9 place-items-center rounded-xl bg-slate-950 text-sm font-black text-white"><?= $i + 1 ?></div>
                        <p class="text-sm font-bold text-slate-700"><?= e($item) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="rounded-[2rem] border border-white bg-white p-6 shadow-sm">
            <h3 class="text-lg font-black text-slate-950">Accesos rápidos</h3>
            <div class="mt-5 grid grid-cols-2 gap-3">
                <?php foreach ([['Usuarios','usuarios'], ['Roles','roles'], ['Permisos','permisos'], ['Configuración','configuracion']] as $link): ?>
                    <?php if (can_access($link[1])): ?>
                        <a href="<?= url($link[1]) ?>" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm font-black text-slate-700 transition hover:border-brand-900/20 hover:bg-brand-50 hover:text-brand-900"><?= e($link[0]) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</section>
