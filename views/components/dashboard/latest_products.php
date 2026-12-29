<?php

/** @var array $latestProducts */
?>

<section class="card overflow-hidden">
    <div class="flex items-center justify-between border-b border-border-subtle p-5">
        <div>
            <h2 class="text-sm font-bold text-ink">Produk Terbaru</h2>
            <p class="mt-1 text-[11px] text-ink-muted">Daftar produk yang baru ditambahkan</p>
        </div>
        <a href="/products" class="text-[11px] font-bold text-brand hover:underline">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table min-w-[680px]">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="latest-products">
                <?php if (!empty($latestProducts)): ?>
                    <?php foreach (array_slice($latestProducts, 0, 5) as $product): ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-soft text-brand">
                                        <span data-icon="box" data-icon-class="h-4 w-4"></span>
                                    </div>
                                    <div>
                                        <b><?= htmlspecialchars($product['name']) ?></b>
                                        <small class="font-mono"><?= htmlspecialchars($product['code'] ?? $product['sku'] ?? '') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($product['category']) ?></td>
                            <td><b><?= $product['stock'] ?></b> <span class="font-normal text-ink-muted"><?= htmlspecialchars($product['baseUnit']) ?></span></td>
                            <td>
                                <span class="status status-<?= htmlspecialchars($product['tone']) ?>">
                                    <i></i><?= htmlspecialchars($product['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-5 py-10 text-center text-xs text-ink-muted">Belum ada data produk terbaru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>