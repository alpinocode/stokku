<?php

/** @var array $lowStockProducts */
?>

<article class="flex flex-col rounded-2xl bg-sidebar p-5 text-white shadow-[0_8px_24px_rgba(19,46,32,0.16)]">
    <div class="mb-4 flex items-start justify-between">
        <div>
            <div class="mb-2 flex items-center gap-2">
                <span data-icon="alert-triangle" data-icon-class="h-4 w-4 text-[#f3c66d]"></span>
                <span class="text-[10px] font-bold tracking-[0.1em] text-[#9bddb0] uppercase">Perlu Perhatian</span>
            </div>
            <h2 class="text-base font-bold">Stok Kritis &amp; Menipis</h2>
        </div>
        <span class="rounded-lg bg-white/10 px-2.5 py-1 text-[11px] font-bold tabular-nums"><?= count($lowStockProducts) ?> Produk</span>
    </div>
    <div id="low-stock-list" class="mb-4 space-y-2.5 pr-1.5 overflow-y-auto" style="max-height: 220px;">
        <?php if (!empty($lowStockProducts)): ?>
            <?php foreach ($lowStockProducts as $product): ?>
                <a href="/stock-in?product=<?= $product['id'] ?>"
                    class="flex items-center gap-3 rounded-xl border border-white/10 bg-white/[0.06] p-3 transition hover:border-white/25 hover:bg-white/[0.11]">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-white/10 text-[#b8e2c5]">
                        <span data-icon="box" data-icon-class="h-4 w-4"></span>
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-bold text-white"><?= htmlspecialchars($product['name']) ?></p>
                        <p class="mt-0.5 font-mono text-[10px] text-white/60"><?= htmlspecialchars($product['code'] ?? $product['sku'] ?? '') ?></p>
                    </div>
                    <div class="ml-auto shrink-0 text-right tabular-nums">
                        <p class="text-xs font-bold"><?= $product['stock'] ?> <span class="text-[10px] font-normal text-white/60"><?= htmlspecialchars($product['baseUnit']) ?></span></p>
                        <p class="text-[10px] font-semibold <?= $product['tone'] === 'red' ? 'text-[#ff9b8e]' : 'text-[#f3c66d]' ?>">
                            <?= htmlspecialchars($product['status']) ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="rounded-xl border border-white/10 bg-white/[0.06] p-4 text-xs text-white/75">Semua stok berada pada jumlah aman.</p>
        <?php endif; ?>
    </div>
    <a href="/products"
        class="mt-auto block w-full rounded-xl border border-white/15 py-2.5 text-center text-[11px] font-bold text-white/90 transition hover:bg-white/10">
        Lihat semua produk
    </a>
</article>