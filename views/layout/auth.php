<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#176b3a" />
    <meta name="description" content="Masuk ke aplikasi inventori StokKu" />
    <title><?= $title ?? "StokKu" ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="/assets/css/style.css" />
    <link rel="icon" type="image/png" href="/assets/img/logo.png">
</head>

<body>
    <div class="grid min-h-screen bg-canvas text-ink lg:grid-cols-[1.05fr_0.95fr]">
        <?= $content ?? "" ?>
    </div>
    <script src="/assets/js/icons.js?v=<?= time() ?>"></script>
    <script src="/assets/js/main.js?v=<?= time() ?>"></script>
</body>

</html>