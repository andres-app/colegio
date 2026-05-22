<div class="grid min-h-screen grid-cols-1 bg-[#F5F7FA] lg:grid-cols-[1.05fr_.95fr]">
    <section class="relative hidden overflow-hidden bg-slate-950 p-10 text-white lg:block">
        <div class="absolute inset-0 opacity-30" style="background: radial-gradient(circle at top left, <?= e(COLEGIO_COLOR_PRIMARY) ?> 0, transparent 35%), radial-gradient(circle at bottom right, #2563eb 0, transparent 32%);"></div>
        <div class="relative z-10 flex h-full flex-col justify-between">
            <div class="inline-flex w-fit items-center gap-3 rounded-3xl bg-white/10 p-3 backdrop-blur">
                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-lg font-black text-slate-950"><?= e(substr(COLEGIO_NOMBRE_CORTO, 0, 1)) ?></div>
                <div>
                    <p class="font-bold"><?= e(COLEGIO_NOMBRE_CORTO) ?></p>
                    <p class="text-xs text-white/60">Sistema escolar premium</p>
                </div>
            </div>

            <div class="max-w-xl">
                <p class="mb-4 inline-flex rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white/80">Instalación independiente por colegio</p>
                <h1 class="text-5xl font-black tracking-tight">Gestión escolar moderna, rápida y ordenada.</h1>
                <p class="mt-5 text-lg leading-8 text-white/65">Dashboard gerencial, roles, permisos y módulos listos para crecer fase por fase.</p>
            </div>

            <div class="grid grid-cols-3 gap-3 text-sm text-white/70">
                <div class="rounded-3xl bg-white/10 p-4 backdrop-blur">PHP 8+</div>
                <div class="rounded-3xl bg-white/10 p-4 backdrop-blur">MySQL</div>
                <div class="rounded-3xl bg-white/10 p-4 backdrop-blur">PWA ready</div>
            </div>
        </div>
    </section>

    <section class="flex items-center justify-center px-5 py-10">
        <div class="w-full max-w-md rounded-[2rem] border border-white bg-white p-6 shadow-premium sm:p-8">
            <div class="mb-8">
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-brand-900">Acceso seguro</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-slate-950">Iniciar sesión</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Ingresa con tu usuario institucional.</p>
            </div>

            <?php if ($error = flash('error')): ?>
                <div class="mb-5 rounded-2xl border border-red-100 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= url('login') ?>" class="space-y-4">
                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Correo electrónico</span>
                    <input type="email" name="email" value="<?= e(old('email')) ?>" autocomplete="email" required class="h-12 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-800 focus:bg-white focus:ring-4 focus:ring-brand-900/10" placeholder="admin@colegio.pe">
                </label>

                <label class="block">
                    <span class="mb-2 block text-sm font-bold text-slate-700">Contraseña</span>
                    <input type="password" name="password" autocomplete="current-password" required class="h-12 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none transition focus:border-brand-800 focus:bg-white focus:ring-4 focus:ring-brand-900/10" placeholder="••••••••">
                </label>

                <button type="submit" class="h-12 w-full rounded-2xl bg-brand-900 text-sm font-black text-white shadow-lg shadow-brand-900/20 transition hover:-translate-y-0.5 hover:bg-slate-950">
                    Entrar al sistema
                </button>
            </form>

            <div class="mt-6 rounded-2xl bg-slate-50 p-4 text-xs leading-6 text-slate-500">
                Usuario inicial: <b>admin@colegio.test</b><br>
                Clave inicial: <b>Admin123*</b>
            </div>
        </div>
    </section>
</div>
