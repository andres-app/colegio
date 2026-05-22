<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="<?= e(COLEGIO_COLOR_PRIMARY) ?>">
    <title><?= e($titulo ?? APP_NAME) ?> | <?= e(COLEGIO_NOMBRE_CORTO) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    },
                    colors: {
                        brand: {
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            700: '#be123c',
                            800: '#9f1239',
                            900: '#7f1d1d'
                        }
                    },
                    boxShadow: {
                        premium: '0 18px 55px rgba(15, 23, 42, 0.08)'
                    }
                }
            }
        }
    </script>
</head>
