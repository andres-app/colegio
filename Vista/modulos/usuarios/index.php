<section class="space-y-5">
    <div class="flex flex-col justify-between gap-4 rounded-[2rem] bg-white p-5 shadow-sm md:flex-row md:items-center">
        <div>
            <h2 class="text-2xl font-black tracking-tight text-slate-950">Usuarios</h2>
            <p class="mt-1 text-sm text-slate-500">Gestión inicial de cuentas del sistema.</p>
        </div>
        <button class="rounded-2xl bg-brand-900 px-5 py-3 text-sm font-black text-white shadow-lg shadow-brand-900/20">+ Nuevo usuario</button>
    </div>

    <div class="overflow-hidden rounded-[2rem] border border-white bg-white shadow-sm">
        <div class="border-b border-slate-100 p-4">
            <input type="search" placeholder="Buscar usuario..." class="h-11 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-900 focus:ring-4 focus:ring-brand-900/10">
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-400">
                    <tr>
                        <th class="px-5 py-4">Nombre</th>
                        <th class="px-5 py-4">Correo</th>
                        <th class="px-5 py-4">Rol</th>
                        <th class="px-5 py-4">Estado</th>
                        <th class="px-5 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach (($usuarios ?? []) as $usuario): ?>
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-bold text-slate-900"><?= e($usuario['nombre']) ?></td>
                            <td class="px-5 py-4 text-slate-500"><?= e($usuario['email']) ?></td>
                            <td class="px-5 py-4 text-slate-600"><?= e($usuario['rol']) ?></td>
                            <td class="px-5 py-4"><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-black text-emerald-700"><?= e($usuario['estado']) ?></span></td>
                            <td class="px-5 py-4 text-right"><button class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-black text-slate-600">Ver</button></td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($usuarios)): ?>
                        <tr><td colspan="5" class="px-5 py-10 text-center text-sm font-semibold text-slate-400">No hay usuarios registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
