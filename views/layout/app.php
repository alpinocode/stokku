<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#176b3a" />
    <meta name="description" content="Dashboard inventori StokKu" />
    <title><?= $title ?? "StokKu" ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="/assets/css/style.css?v=<?= time() ?>" />
    <link rel="icon" type="image/png" href="/assets/img/logo.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        if (typeof Chart === 'undefined') {
            document.write('<script src="/assets/js/chart.umd.min.js"><\/script>');
        }
    </script>
</head>

<body>
    <div class="h-screen overflow-hidden bg-canvas text-ink">
        <?php require __DIR__ . '/../components/sidebar.php'; ?>
        <main class="flex h-screen flex-col lg:ml-[248px]">
            <?php require __DIR__ . '/../components/navbar.php'; ?>
            <div class="flex-1 overflow-y-auto">
                <div class="mx-auto max-w-[1440px] p-5 md:p-8">
                    <?= $content ?? "" ?>
                </div>
            </div>
        </main>
    </div>

    <?php require __DIR__ . '/../components/modals/logout_modal.php'; ?>
    <?php require __DIR__ . '/../components/toast.php'; ?>

    <script src="/assets/js/icons.js?v=<?= time() ?>"></script>
    <script src="/assets/js/main.js?v=<?= time() ?>"></script>
    <?php if (!empty($pageScript)): ?>
        <script src="/assets/js/<?= htmlspecialchars($pageScript) ?>?v=<?= time() ?>"></script>
    <?php endif; ?>
</body>

</html>