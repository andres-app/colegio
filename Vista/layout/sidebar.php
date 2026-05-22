<?php
$menu = [
    ['label' => 'Dashboard', 'url' => 'dashboard', 'icon' => '📊', 'modulo' => 'dashboard'],
    ['section' => 'Gestión escolar'],
    ['label' => 'Estudiantes', 'url' => 'estudiantes', 'icon' => '🎓', 'modulo' => 'estudiantes'],
    ['label' => 'Apoderados', 'url' => 'apoderados', 'icon' => '👨‍👩‍👧', 'modulo' => 'apoderados'],
    ['label' => 'Docentes', 'url' => 'docentes', 'icon' => '👩‍🏫', 'modulo' => 'docentes'],
    ['label' => 'Matrícula', 'url' => 'matricula', 'icon' => '📝', 'modulo' => 'matricula'],
    ['label' => 'Grados', 'url' => 'grados', 'icon' => '🏫', 'modulo' => 'grados'],
    ['label' => 'Secciones', 'url' => 'secciones', 'icon' => '🧩', 'modulo' => 'secciones'],
    ['section' => 'Académico'],
    ['label' => 'Asistencia', 'url' => 'asistencia', 'icon' => '✅', 'modulo' => 'asistencia'],
    ['label' => 'Notas', 'url' => 'notas', 'icon' => '📘', 'modulo' => 'notas'],
    ['label' => 'Comunicados', 'url' => 'comunicados', 'icon' => '📣', 'modulo' => 'comunicados'],
    ['section' => 'Finanzas'],
    ['label' => 'Pagos', 'url' => 'pagos', 'icon' => '💳', 'modulo' => 'pagos'],
    ['label' => 'Reportes', 'url' => 'reportes', 'icon' => '📈', 'modulo' => 'reportes'],
    ['section' => 'Sistema'],
    ['label' => 'Usuarios', 'url' => 'usuarios', 'icon' => '👥', 'modulo' => 'usuarios'],
    ['label' => 'Roles', 'url' => 'roles', 'icon' => '🛡️', 'modulo' => 'roles'],
    ['label' => 'Permisos', 'url' => 'permisos', 'icon' => '🔐', 'modulo' => 'permisos'],
    ['label' => 'Configuración', 'url' => 'configuracion', 'icon' => '⚙️', 'modulo' => 'configuracion'],
    ['label' => 'Auditoría', 'url' => 'auditoria', 'icon' => '🧾', 'modulo' => 'auditoria'],
];
?>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-72 border-r border-white/70 bg-white/90 px-4 py-4 shadow-premium backdrop-blur-xl lg:block">
    <div class="flex h-full flex-col">
        <div class="flex items-center gap-3 rounded-3xl bg-slate-950 p-3 text-white">
            <div class="grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-xl font-bold">
                <?= e(substr(COLEGIO_NOMBRE_CORTO, 0, 1)) ?>
            </div>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold leading-5"><?= e(COLEGIO_NOMBRE_CORTO) ?></p>
                <p class="text-xs text-white/60">Sistema escolar</p>
            </div>
        </div>

        <nav class="mt-5 flex-1 space-y-1 overflow-y-auto pr-1">
            <?php foreach ($menu as $item): ?>
                <?php if (isset($item['section'])): ?>
                    <p class="px-3 pb-1 pt-5 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400"><?= e($item['section']) ?></p>
                    <?php continue; ?>
                <?php endif; ?>

                <?php if (!can_access($item['modulo'])) continue; ?>

                <a href="<?= url($item['url']) ?>"
                   class="group flex items-center gap-3 rounded-2xl px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950 <?= is_active($item['url']) ? 'bg-brand-900 text-white hover:bg-brand-900 hover:text-white' : '' ?>">
                    <span class="grid h-8 w-8 place-items-center rounded-xl bg-slate-100 text-base group-hover:bg-white/80 <?= is_active($item['url']) ? 'bg-white/15' : '' ?>"><?= $item['icon'] ?></span>
                    <span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="mt-4 rounded-3xl border border-slate-200 bg-slate-50 p-3">
            <p class="text-xs font-semibold text-slate-500">Sesión activa</p>
            <p class="mt-1 truncate text-sm font-bold text-slate-900"><?= e(Auth::user()['nombre'] ?? 'Usuario') ?></p>
            <p class="truncate text-xs text-slate-500"><?= e(Auth::user()['rol_nombre'] ?? '') ?></p>
        </div>
    </div>
</aside>
