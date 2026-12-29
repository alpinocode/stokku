<?php

/** @var array $summary */
$outCount = (int) ($summary['out_of_stock_count'] ?? 0);
$lowCount = (int) ($summary['low_stock_count'] ?? 0);
?>

<section class="mb-6 grid gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
    <article class="card p-4">
        <div class="mb-4 flex items-start justify-between">
            <div data-icon="box" data-icon-class="h-[18px] w-[18px]" class="grid h-9 w-9 place-items-center rounded-[10px] bg-brand-soft text-brand"></div>
            <span class="rounded-full bg-surface-subtle px-2.5 py-1 text-[10px] font-semibold text-ink-muted">Katalog</span>
        </div>
        <p class="text-[11px] font-semibold text-ink-muted">Total Produk</p>
        <p class="mt-1 text-[24px] font-bold tracking-[-0.03em] text-ink tabular-nums"><?= number_format($summary['total_products'], 0, ',', '.') ?></p>
        <p class="mt-2 text-[11px] font-medium text-ink-muted">Produk terdaftar aktif</p>
    </article>

    <article class="card p-4 <?= $outCount > 0 ? '!border-danger/35 !bg-danger-soft/35' : '' ?>">
        <div class="mb-4 flex items-start justify-between">
            <div data-icon="alert-circle" data-icon-class="h-[18px] w-[18px]" class="grid h-9 w-9 place-items-center rounded-[10px] bg-danger-soft text-danger"></div>
            <?php if ($outCount > 0): ?>
                <span class="rounded-full bg-danger-soft px-2.5 py-1 text-[10px] font-bold text-danger">Kritis</span>
            <?php else: ?>
                <span class="rounded-full bg-brand-soft px-2.5 py-1 text-[10px] font-bold text-brand">Aman</span>
            <?php endif; ?>
        </div>
        <p class="text-[11px] font-semibold text-ink-muted">Stok Habis</p>
        <p class="mt-1 text-[24px] font-bold tracking-[-0.03em] tabular-nums <?= $outCount > 0 ? 'text-danger' : 'text-ink' ?>"><?= number_format($outCount, 0, ',', '.') ?></p>
        <p class="mt-2 text-[11px] font-medium <?= $outCount > 0 ? 'text-danger' : 'text-ink-muted' ?>">
            <?= $outCount > 0 ? 'Perlu segera restok' : 'Tidak ada stok kosong' ?>
        </p>
    </article>

    <article class="card p-4 <?= $lowCount > 0 ? '!border-warning/35 !bg-warning-soft/45' : '' ?>">
        <div class="mb-4 flex items-start justify-between">
            <div data-icon="clipboard" data-icon-class="h-[18px] w-[18px]" class="grid h-9 w-9 place-items-center rounded-[10px] bg-warning-soft text-warning"></div>
            <?php if ($lowCount > 0): ?>
                <span class="rounded-full bg-warning-soft px-2.5 py-1 text-[10px] font-bold text-warning">Peringatan</span>
            <?php else: ?>
                <span class="rounded-full bg-brand-soft px-2.5 py-1 text-[10px] font-bold text-brand">Aman</span>
            <?php endif; ?>
        </div>
        <p class="text-[11px] font-semibold text-ink-muted">Stok Menipis</p>
        <p class="mt-1 text-[24px] font-bold tracking-[-0.03em] tabular-nums <?= $lowCount > 0 ? 'text-warning' : 'text-ink' ?>"><?= number_format($lowCount, 0, ',', '.') ?></p>
        <p class="mt-2 text-[11px] font-medium <?= $lowCount > 0 ? 'text-warning' : 'text-ink-muted' ?>">
            <?= $lowCount > 0 ? 'Di bawah batas minimum' : 'Semua di atas minimum' ?>
        </p>
    </article>

    <article class="card p-4">
        <div class="mb-4 flex items-start justify-between">
            <div data-icon="chart" data-icon-class="h-[18px] w-[18px]" class="grid h-9 w-9 place-items-center rounded-[10px] bg-info-soft text-info"></div>
            <span class="rounded-full bg-surface-subtle px-2.5 py-1 text-[10px] font-semibold text-ink-muted">Valuasi</span>
        </div>
        <p class="text-[11px] font-semibold text-ink-muted">Nilai Inventori</p>
        <p class="mt-1 text-[24px] font-bold tracking-[-0.03em] text-ink tabular-nums">Rp <?= number_format($summary['inventory_value'], 0, ',', '.') ?></p>
        <p class="mt-2 text-[11px] font-medium text-ink-muted">Berdasarkan stok saat ini</p>
    </article>
</section>