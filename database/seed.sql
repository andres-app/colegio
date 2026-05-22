INSERT INTO colegio_config (nombre, nombre_corto, color_primary, email, telefono, direccion)
VALUES ('Colegio Demo', 'Demo School', '#7f1d1d', 'contacto@colegio.test', '000000000', 'Dirección institucional');

INSERT INTO roles (codigo, nombre, descripcion) VALUES
('superadmin', 'Superadmin local', 'Control total de la instalación del colegio.'),
('admin', 'Administrador del colegio', 'Administra usuarios, estudiantes, docentes, matrícula y configuración académica.'),
('director', 'Director', 'Acceso gerencial a indicadores y reportes generales.'),
('coordinador', 'Coordinador académico', 'Gestiona cursos, docentes, horarios, periodos, notas y seguimiento académico.'),
('secretaria', 'Secretaría / Matrícula', 'Registra estudiantes, apoderados, documentos y matrícula.'),
('tesoreria', 'Tesorería / Caja', 'Gestiona pagos, deudas, descuentos, comprobantes y reportes financieros.'),
('docente', 'Docente', 'Registra asistencia, notas, tareas y comunicados de sus aulas.'),
('tutor', 'Tutor / Auxiliar', 'Controla asistencia, tardanzas, incidencias y seguimiento del aula.'),
('psicologia', 'Psicología / Convivencia', 'Registra seguimiento socioemocional, alertas, entrevistas y casos.'),
('apoderado', 'Padre / Apoderado', 'Consulta notas, asistencia, pagos, comunicados y documentos de sus hijos.'),
('estudiante', 'Estudiante', 'Consulta tareas, notas, horario, materiales y comunicados.');

INSERT INTO modulos (codigo, nombre, grupo, ruta_base, icono, orden) VALUES
('dashboard', 'Dashboard', 'Principal', 'dashboard', 'chart', 1),
('usuarios', 'Usuarios', 'Sistema', 'usuarios', 'users', 2),
('roles', 'Roles', 'Sistema', 'roles', 'shield', 3),
('permisos', 'Permisos', 'Sistema', 'permisos', 'lock', 4),
('estudiantes', 'Estudiantes', 'Gestión escolar', 'estudiantes', 'student', 5),
('apoderados', 'Apoderados', 'Gestión escolar', 'apoderados', 'family', 6),
('docentes', 'Docentes', 'Gestión escolar', 'docentes', 'teacher', 7),
('grados', 'Grados', 'Configuración académica', 'grados', 'school', 8),
('secciones', 'Secciones', 'Configuración académica', 'secciones', 'grid', 9),
('matricula', 'Matrícula', 'Gestión escolar', 'matricula', 'file', 10),
('asistencia', 'Asistencia', 'Académico', 'asistencia', 'check', 11),
('notas', 'Notas', 'Académico', 'notas', 'book', 12),
('comunicados', 'Comunicados', 'Comunicación', 'comunicados', 'megaphone', 13),
('pagos', 'Pagos', 'Finanzas', 'pagos', 'card', 14),
('reportes', 'Reportes', 'Reportes', 'reportes', 'report', 15),
('configuracion', 'Configuración', 'Sistema', 'configuracion', 'settings', 16),
('auditoria', 'Auditoría', 'Sistema', 'auditoria', 'history', 17);

INSERT INTO usuarios (rol_id, nombre, email, password, estado)
SELECT id, 'Administrador Inicial', 'admin@colegio.test', '$2y$12$njc91C.VqxJuNODYtxJf1OQmeDq6hUsAOD/iJagY7Vz.h/EuialYm', 'ACTIVO'
FROM roles WHERE codigo = 'superadmin';

-- Superadmin: acceso total.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 1, 1, 1
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'superadmin';

-- Admin: casi total, sin eliminar masivamente por defecto.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 0, 1, 1
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'admin';

-- Director: vista y exportación gerencial.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 0, 0, 0, 1, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'director'
AND m.codigo IN ('dashboard','estudiantes','docentes','asistencia','notas','comunicados','pagos','reportes');

-- Coordinador académico.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 0, 1, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'coordinador'
AND m.codigo IN ('dashboard','docentes','grados','secciones','asistencia','notas','comunicados','reportes');

-- Secretaría / Matrícula.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 0, 1, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'secretaria'
AND m.codigo IN ('dashboard','estudiantes','apoderados','matricula','grados','secciones','reportes');

-- Tesorería.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 0, 1, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'tesoreria'
AND m.codigo IN ('dashboard','estudiantes','pagos','reportes');

-- Docente.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 0, 0, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'docente'
AND m.codigo IN ('dashboard','asistencia','notas','comunicados');

-- Tutor / Auxiliar.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 0, 0, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'tutor'
AND m.codigo IN ('dashboard','estudiantes','asistencia','comunicados');

-- Psicología / Convivencia: por ahora dashboard, estudiantes y reportes.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 1, 1, 0, 1, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'psicologia'
AND m.codigo IN ('dashboard','estudiantes','reportes');

-- Apoderado.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 0, 0, 0, 0, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'apoderado'
AND m.codigo IN ('dashboard','asistencia','notas','comunicados','pagos');

-- Estudiante.
INSERT INTO permisos (rol_id, modulo_id, can_view, can_create, can_edit, can_delete, can_export, can_approve)
SELECT r.id, m.id, 1, 0, 0, 0, 0, 0
FROM roles r CROSS JOIN modulos m
WHERE r.codigo = 'estudiante'
AND m.codigo IN ('dashboard','asistencia','notas','comunicados');

INSERT INTO periodos_academicos (nombre, anio, fecha_inicio, fecha_fin, estado)
VALUES ('Año Académico 2026', 2026, '2026-03-01', '2026-12-20', 'ACTIVO');

INSERT INTO niveles (nombre, orden) VALUES
('Inicial', 1),
('Primaria', 2),
('Secundaria', 3);
