<?php

/** @var array $topSellingProducts */
?>

<section class="card overflow-hidden">
    <div class="flex items-center justify-between border-b border-border-subtle p-5">
        <div>
            <h2 class="text-sm font-bold text-ink">Produk Terlaris</h2>
            <p class="mt-1 text-[11px] text-ink-muted">Top 5 produk paling banyak terjual dalam 30 hari terakhir</p>
        </div>
        <?php if (($_SESSION['user']['role'] ?? '') !== 'employee'): ?>
            <a href="/report" class="text-[11px] font-bold text-brand hover:underline">Lihat laporan</a>
        <?php endif; ?>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table min-w-[740px]">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Terjual</th>
                    <th>Omzet</th>
                    <th>Sisa Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="top-selling-products">
                <?php if (!empty($topSellingProducts)): ?>
                    <?php foreach ($topSellingProducts as $idx => $product): ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-soft text-xs font-bold text-brand tabular-nums">
                                        #<?= $idx + 1 ?>
                                    </div>
                                    <div>
                                        <b><?= htmlspecialchars($product['name']) ?></b>
                                        <small class="font-mono"><?= htmlspecialchars($product['code']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($product['category']) ?></td>
                            <td><b><?= number_format($product['soldQty'], 0, ',', '.') ?></b> <span class="font-normal text-ink-muted"><?= htmlspecialchars($product['baseUnit']) ?></span></td>
                            <td><b class="text-brand"><?= format_rupiah($product['revenue']) ?></b></td>
                            <td><b><?= number_format($product['stock'], 0, ',', '.') ?></b> <span class="font-normal text-ink-muted"><?= htmlspecialchars($product['baseUnit']) ?></span></td>
                            <td>
                                <span class="status status-<?= htmlspecialchars($product['tone']) ?>">
                                    <i></i><?= htmlspecialchars($product['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-xs text-ink-muted">Belum ada data penjualan dalam 30 hari terakhir.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
