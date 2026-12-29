<?php
$title = "Laporan | StokKu";
$pageLabel = "Laporan";

$startDate = isset($startDate) ? (string) $startDate : date('Y-m-01');
$endDate = isset($endDate) ? (string) $endDate : date('Y-m-d');
$selectedProductId = isset($selectedProductId) ? $selectedProductId : null;
$products = isset($products) && is_array($products) ? $products : [];
$report = isset($report) && is_array($report) ? $report : null;
$reportError = isset($reportError) && is_string($reportError) ? $reportError : null;
$invalidStart = isset($invalidStart) ? (bool) $invalidStart : ($reportError !== null);
$invalidEnd = isset($invalidEnd) ? (bool) $invalidEnd : ($reportError !== null);

$summary = $report['summary'] ?? [];
$inventoryValue = $summary['inventory_value'] ?? null;
$productsCount = (int) ($summary['products_count'] ?? 0);
$totalStockIn = (int) ($summary['stock_in'] ?? 0);
$totalStockOut = (int) ($summary['stock_out'] ?? 0);
$totalSales = (int) ($summary['sales'] ?? 0);
$totalLoss = (int) ($summary['loss'] ?? 0);
$lossIncomplete = (bool) ($summary['loss_incomplete'] ?? false);
$truncated = (bool) ($report['truncated'] ?? false);

$lastPrices = $report['lastPrices'] ?? [];
$movements = [];
foreach ($report['movements'] ?? [] as $row) {
    $quantity = (int) ($row['quantity'] ?? 0);
    $conversion = (int) ($row['quantity_perunit'] ?? 0);
    $isMasuk = ($row['type'] ?? '') === 'Masuk';
    $perPack = $lastPrices[(int) ($row['product_id'] ?? 0)] ?? null;
    $totalCost = ($perPack !== null && $conversion > 0)
        ? (int) round($quantity * $perPack / $conversion)
        : $quantity * (int) ($row['unit_price'] ?? 0);
    $movements[] = [
        'type' => (string) ($row['type'] ?? ''),
        'id' => (string) ($row['transaction_code'] ?? ''),
        'product' => (string) ($row['product_name'] ?? '-'),
        'inputQuantity' => $quantity,
        'inputUnit' => (string) ($row['purchase_unit'] ?? ''),
        'baseQuantity' => $isMasuk ? $quantity * $conversion : $quantity,
        'baseUnit' => (string) ($row['base_unit'] ?? ''),
        'reason' => (string) ($row['reason'] ?? ''),
        'supplier' => (string) ($row['supplier_company'] ?? ''),
        'totalPurchaseCost' => (int) ($row['price'] ?? 0) * $quantity,
        'totalRevenue' => (int) ($row['price'] ?? 0),
        'totalCost' => $totalCost,
        'createdByName' => (string) ($row['user_name'] ?? '-'),
        'createdByRole' => format_role((string) ($row['user_role'] ?? '')),
        'date' => format_date_indonesia($row),
    ];
}

ob_start();
?>

<section>
    <div class="mb-6">
        <p class="page-kicker">Analitik &amp; Audit</p>
        <h1 class="page-title">Laporan Inventori</h1>
        <p class="page-subtitle">Pilih periode untuk melihat laporan pergerakan dan nilai inventori.</p>
    </div>
    <div class="card overflow-hidden">
        <form id="report-form" method="get" class="border-b border-border-subtle p-5" novalidate>
            <div class="flex flex-wrap items-end gap-3">
                <label class="block text-xs font-bold text-ink" for="start-date">Tanggal awal
                    <input id="start-date" name="startDate" type="date"
                        value="<?= htmlspecialchars((string) $startDate) ?>"
                        class="form-input mt-1 w-40<?= $invalidStart ? ' !border-danger' : '' ?>" />
                </label>
                <label class="block text-xs font-bold text-ink" for="end-date">Tanggal akhir
                    <input id="end-date" name="endDate" type="date" value="<?= htmlspecialchars((string) $endDate) ?>"
                        class="form-input mt-1 w-40<?= $invalidEnd ? ' !border-danger' : '' ?>" />
                </label>
                <div class="block text-xs font-bold text-ink">
                    <span>Produk</span>
                    <?php
                    $reportProductItems = [];
                    foreach ($products as $prod) {
                        $reportProductItems[] = [
                            'value' => (string) ($prod['product_id'] ?? ''),
                            'name'  => (string) ($prod['product_name'] ?? ''),
                            'code'  => (string) ($prod['product_code'] ?? ''),
                        ];
                    }
                    $productDropdown = [
                        'inputId'          => 'report-product',
                        'inputName'        => 'productId',
                        'value'            => $selectedProductId !== null ? (string) $selectedProductId : '',
                        'includeAllOption' => true,
                        'allLabel'         => 'Semua Produk',
                        'menuAlign'        => 'left',
                        'buttonClass'      => 'mt-1.5 h-[42px] w-60 justify-between',
                        'labelClass'       => 'max-w-[190px]',
                        'items'            => $reportProductItems,
                    ];
                    require __DIR__ . '/../components/product_dropdown.php';
                    ?>
                </div>
                <button type="submit" class="btn-primary px-5">
                    <span data-icon="chart" data-icon-class="h-4 w-4"></span> Tampilkan Laporan
                </button>
            </div>
            <?php if ($reportError !== null): ?>
                <p id="report-error" class="mt-2 text-xs font-semibold text-danger">
                    <?= htmlspecialchars($reportError) ?>
                </p>
            <?php else: ?>
                <p id="report-error" class="mt-2 hidden text-xs font-semibold text-danger"></p>
            <?php endif; ?>
        </form>
        <div id="report-placeholder"
            class="hidden flex-col items-center justify-center gap-2 py-16 text-center text-ink-muted">
            <span data-icon="chart" data-icon-class="h-10 w-10 opacity-30"></span>
            <p class="text-xs font-semibold">Pilih periode dan tekan “Tampilkan Laporan” untuk melihat laporan.</p>
        </div>
        <div id="report-result">
            <div class="grid gap-3 border-b border-border-subtle p-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="stat-tile">
                    <p class="text-[11px] font-semibold text-ink-muted">Total nilai produk masuk</p>
                    <p id="report-value" class="mt-1 text-lg font-bold text-ink tabular-nums"><?= format_rupiah($inventoryValue ?? 0) ?></p>
                </div>
                <div class="stat-tile">
                    <p class="text-[11px] font-semibold text-ink-muted">Jumlah produk dalam periode</p>
                    <p id="report-products" class="mt-1 text-lg font-bold text-ink tabular-nums"><?= $productsCount ?> produk</p>
                </div>
                <div class="stat-tile border-l-3 border-l-brand">
                    <p class="text-[11px] font-semibold text-ink-muted">Penjualan dalam periode</p>
                    <p id="report-sales" class="mt-1 text-lg font-bold text-brand tabular-nums"><?= format_rupiah($totalSales) ?>
                    </p>
                </div>
                <div class="stat-tile border-l-3 border-l-danger">
                    <p class="text-[11px] font-semibold text-ink-muted">Kerugian dalam periode</p>
                    <p id="report-loss" class="mt-1 text-lg font-bold text-danger tabular-nums"><?= format_rupiah($totalLoss) ?>
                    </p>
                </div>
            </div>
            <div class="p-5">
                <h2 class="mb-4 text-xs font-bold text-ink">Riwayat pergerakan stok</h2>
                <div id="report-movements" class="space-y-2">
                    <?php if (!empty($movements)): ?>
                        <?php foreach ($movements as $movement):
                            $isMasuk = $movement['type'] === 'Masuk';
                            $quantity = $isMasuk
                                ? "{$movement['inputQuantity']} " . htmlspecialchars($movement['inputUnit']) . " ({$movement['baseQuantity']} " . htmlspecialchars($movement['baseUnit']) . ")"
                                : "{$movement['baseQuantity']} " . htmlspecialchars($movement['baseUnit']);

                            if ($isMasuk) {
                                $value = 'Pembelian ' . format_rupiah($movement['totalPurchaseCost'] ?? 0);
                                $badgeLabel = 'Masuk';
                                $badgeClass = 'bg-brand-soft text-brand';
                                $extraMeta = $movement['supplier'] !== '' ? 'Supplier: ' . htmlspecialchars($movement['supplier']) : null;
                            } elseif (in_array($movement['reason'] ?? '', ['sold', 'Terjual'], true)) {
                                $value = 'Penjualan ' . format_rupiah($movement['totalRevenue'] ?? 0);
                                $badgeLabel = 'Terjual';
                                $badgeClass = 'bg-surface-subtle text-ink-secondary';
                                $extraMeta = null;
                            } elseif (in_array($movement['reason'] ?? '', ['expired', 'Kadaluarsa'], true)) {
                                $value = 'Kerugian ' . format_rupiah($movement['totalCost'] ?? 0);
                                $badgeLabel = 'Kadaluarsa';
                                $badgeClass = 'bg-warning-soft text-warning';
                                $extraMeta = null;
                            } else {
                                $value = 'Kerugian ' . format_rupiah($movement['totalCost'] ?? 0);
                                $badgeLabel = 'Rusak';
                                $badgeClass = 'bg-danger-soft text-danger';
                                $extraMeta = null;
                            }
                            ?>
                            <div class="flex items-center gap-3 rounded-xl border border-border-subtle bg-surface-subtle/40 p-3 text-xs">
                                <div
                                    class="grid h-[34px] w-[34px] shrink-0 place-items-center rounded-[9px] <?= !$isMasuk ? 'bg-danger-soft text-danger' : 'bg-brand-soft text-brand' ?>">
                                    <span data-icon="<?= $isMasuk ? 'arrow-down' : 'arrow-up' ?>"
                                        data-icon-class="h-4 w-4"></span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <b class="text-ink"><?= htmlspecialchars($movement['product']) ?></b>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold <?= $badgeClass ?>"><?= $badgeLabel ?></span>
                                    </div>
                                    <p class="mt-1 text-[11px] text-ink-muted">
                                        <span class="font-mono"><?= htmlspecialchars($movement['id']) ?></span> · <?= htmlspecialchars($movement['date']) ?>
                                    </p>
                                    <p class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] text-ink-secondary">
                                        <?php if ($extraMeta !== null): ?>
                                            <span><?= $extraMeta ?></span>
                                            <span class="text-ink-muted">&middot;</span>
                                        <?php endif; ?>
                                        <span class="text-ink-muted">Oleh: <span class="font-medium text-ink-secondary"><?= htmlspecialchars($movement['createdByName']) ?></span> (<?= htmlspecialchars($movement['createdByRole']) ?>)</span>
                                    </p>
                                </div>
                                <div class="text-right tabular-nums">
                                    <b
                                        class="<?= $isMasuk ? 'text-brand' : 'text-danger' ?>"><?= $isMasuk ? '+' : '-' ?><?= $quantity ?></b>
                                    <p class="mt-0.5 text-[11px] text-ink-muted"><?= $value ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="rounded-xl border border-border-subtle py-10 text-center text-xs text-ink-muted">Tidak ada
                            pergerakan stok pada periode ini.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>