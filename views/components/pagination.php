<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/Helpers/pagination.php';

if (!isset($pagination) || !is_array($pagination)) {
    return;
}

$paginationId = (string) ($pagination['id'] ?? 'pagination');
$paginationLabel = (string) ($pagination['label'] ?? 'data');
$paginationTotal = (int) ($pagination['total'] ?? 0);
$paginationPerPage = (int) ($pagination['perPage'] ?? 10);
$paginationPage = (int) ($pagination['page'] ?? 1);
$paginationTotalPages = (int) ($pagination['totalPages'] ?? 1);

$paginationFrom = $paginationTotal === 0 ? 0 : ($paginationPage - 1) * $paginationPerPage + 1;
$paginationTo = min($paginationTotal, $paginationPage * $paginationPerPage);

if ($paginationTotalPages <= 7) {
    $paginationPages = range(1, $paginationTotalPages);
} else {
    $windowStart = max(2, $paginationPage - 2);
    $windowEnd = min($paginationTotalPages - 1, $paginationPage + 2);

    if ($paginationPage <= 3) {
        $windowStart = 2;
        $windowEnd = 5;
    } elseif ($paginationPage >= $paginationTotalPages - 2) {
        $windowStart = $paginationTotalPages - 4;
        $windowEnd = $paginationTotalPages - 1;
    }

    $paginationPages = [1];
    if ($windowStart > 2) {
        $paginationPages[] = '...';
    }
    for ($i = $windowStart; $i <= $windowEnd; $i++) {
        $paginationPages[] = $i;
    }
    if ($windowEnd < $paginationTotalPages - 1) {
        $paginationPages[] = '...';
    }
    $paginationPages[] = $paginationTotalPages;
}
?>

<nav id="<?= htmlspecialchars($paginationId) ?>" aria-label="Navigasi halaman <?= htmlspecialchars($paginationLabel) ?>"
    class="flex flex-wrap items-center justify-between gap-2 border-t border-border-subtle px-5 py-3.5 text-xs text-ink-muted">
    <span class="tabular-nums">Menampilkan <?= $paginationFrom ?>&ndash;<?= $paginationTo ?> dari <?= $paginationTotal ?> <?= htmlspecialchars($paginationLabel) ?></span>
    <div class="flex items-center gap-1.5">
        <?php if ($paginationPage > 1): ?>
            <a href="<?= htmlspecialchars(stokku_pagination_url($paginationPage - 1)) ?>"
                class="rounded-lg border border-border px-2.5 py-1.5 text-[11px] font-semibold text-ink-secondary transition-colors hover:bg-surface-subtle focus:outline-none focus:ring-2 focus:ring-brand/20"
                aria-label="Halaman sebelumnya">Sebelumnya</a>
        <?php else: ?>
            <span class="cursor-not-allowed rounded-lg border border-border px-2.5 py-1.5 text-[11px] font-semibold opacity-45 select-none"
                aria-disabled="true">Sebelumnya</span>
        <?php endif; ?>

        <?php foreach ($paginationPages as $pageNumber): ?>
            <?php if ($pageNumber === '...'): ?>
                <span class="px-1 text-ink-muted select-none" aria-hidden="true">&hellip;</span>
            <?php elseif ($pageNumber === $paginationPage): ?>
                <span class="cursor-default rounded-lg border border-brand bg-brand px-2.5 py-1.5 text-[11px] font-bold text-white tabular-nums select-none"
                    aria-current="page"><?= $pageNumber ?></span>
            <?php else: ?>
                <a href="<?= htmlspecialchars(stokku_pagination_url((int) $pageNumber)) ?>"
                    class="rounded-lg border border-border px-2.5 py-1.5 text-[11px] font-semibold text-ink-secondary tabular-nums transition-colors hover:bg-surface-subtle focus:outline-none focus:ring-2 focus:ring-brand/20"
                    aria-label="Ke halaman <?= $pageNumber ?>"><?= $pageNumber ?></a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($paginationPage < $paginationTotalPages): ?>
            <a href="<?= htmlspecialchars(stokku_pagination_url($paginationPage + 1)) ?>"
                class="rounded-lg border border-border px-2.5 py-1.5 text-[11px] font-semibold text-ink-secondary transition-colors hover:bg-surface-subtle focus:outline-none focus:ring-2 focus:ring-brand/20"
                aria-label="Halaman berikutnya">Berikutnya</a>
        <?php else: ?>
            <span class="cursor-not-allowed rounded-lg border border-border px-2.5 py-1.5 text-[11px] font-semibold opacity-45 select-none"
                aria-disabled="true">Berikutnya</span>
        <?php endif; ?>
    </div>
</nav>