<?php require ROOT_PATH . '/Vista/layout/header.php'; ?>
<body class="min-h-screen bg-[#F5F7FA] text-slate-900 antialiased">
    <div class="min-h-screen lg:flex">
        <?php require ROOT_PATH . '/Vista/layout/sidebar.php'; ?>

        <div class="min-w-0 flex-1 lg:pl-72">
            <?php require ROOT_PATH . '/Vista/layout/topbar.php'; ?>

            <main class="mx-auto w-full max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                <?php require $viewFile; ?>
            </main>

            <?php require ROOT_PATH . '/Vista/layout/footer.php'; ?>
        </div>
    </div>

    <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
