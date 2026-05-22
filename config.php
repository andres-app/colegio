<?php
/**
 * Configuración por instalación/colegio.
 * Este archivo es lo único que debería cambiar entre Colegio A, B o C.
 */

declare(strict_types=1);

date_default_timezone_set('America/Lima');

const APP_NAME = 'Sistema Escolar';
const APP_ENV = 'local'; // local | production
const APP_DEBUG = true;

// Si instalas en raíz del dominio, deja BASE_URL vacío: ''
// Si instalas en subcarpeta, usa: '/sistema'
const BASE_URL = '';

const DB_HOST = 'localhost';
const DB_NAME = 'u274409976_colegiodb';
const DB_USER = 'u274409976_colegiodb';
const DB_PASS = 'Dev2804751$$$';
const DB_CHARSET = 'utf8mb4';

const COLEGIO_NOMBRE = 'Colegio Demo';
const COLEGIO_NOMBRE_CORTO = 'Demo School';
const COLEGIO_COLOR_PRIMARY = '#7f1d1d'; // guinda premium
const COLEGIO_LOGO = 'public/img/logo.png';

const ROOT_PATH = __DIR__;
const STORAGE_PATH = ROOT_PATH . '/storage';
const PUBLIC_PATH = ROOT_PATH . '/public';

const SESSION_NAME = 'school_session';
const SESSION_LIFETIME = 7200; // 2 horas

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    error_reporting(0);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}
