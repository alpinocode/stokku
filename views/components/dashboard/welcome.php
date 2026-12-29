<?php

/** @var string $formattedDate */
/** @var string $userName */
?>

<section class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <p id="dashboard-date" class="mb-1 text-xs font-bold tracking-[0.04em] text-brand"><?= $formattedDate ?></p>
        <h1 class="text-[26px] font-bold tracking-[-0.03em] text-ink md:text-[30px]">
            Selamat datang, <span id="welcome-name"><?= htmlspecialchars($userName) ?></span>
        </h1>
        <p class="mt-1 text-[13px] text-ink-muted">Berikut ringkasan inventori tokomu hari ini.</p>
    </div>
</section>