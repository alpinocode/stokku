<?php
$title = "Stok Keluar | StokKu";
$pageLabel = "Stok Keluar";
$pageScript = "pages/stock_out.js";

$stockOuts = isset($stockOuts) && is_array($stockOuts) ? $stockOuts : [];
$products = isset($products) && is_array($products) ? $products : [];
$lastPurchasePrices = isset($lastPurchasePrices) && is_array($lastPurchasePrices) ? $lastPurchasePrices : [];

$reasonLabels = [
    'sold' => 'Terjual',
    'damaged' => 'Rusak',
    'expired' => 'Kadaluarsa',
];

$rows = [];
foreach ($stockOuts as $row) {
    $quantity = (int) ($row['quantity'] ?? 0);
    $reason = (string) ($row['reason'] ?? '');
    $isSold = in_array($reason, ['sold', 'Terjual'], true);
    $perPack = $lastPurchasePrices[(int) ($row['product_id'] ?? 0)] ?? null;
    $conversion = (int) ($row['quantity_perunit'] ?? 0);
    $totalCost = ($perPack !== null && $conversion > 0) ? (int) round($perPack / $conversion * $quantity) : null;
    $rows[] = [
        'code' => (string) ($row['transaction_code'] ?? ''),
        'product' => (string) ($row['product_name'] ?? '-'),
        'baseQuantity' => $quantity,
        'baseUnit' => (string) ($row['base_unit'] ?? ''),
        'totalRevenue' => $isSold ? (int) ($row['price_stock_out'] ?? 0) : 0,
        'totalCost' => $totalCost,
        'reason' => $reason,
        'reasonLabel' => $reasonLabels[$reason] ?? $reason,
        'notes' => (string) (($row['description'] ?? '') !== '' ? $row['description'] : '-'),
        'createdByName' => (string) ($row['user_name'] ?? '-'),
        'createdByRole' => format_role((string) ($row['user_role'] ?? '')),
        'date' => format_date_indonesia($row),
    ];
}
$stockOuts = $rows;

$productOptions = array_map(static fn(array $p): array => [
    'id' => (int) $p['product_id'],
    'name' => (string) $p['product_name'],
    'baseUnit' => (string) $p['base_unit'],
    'stock' => (int) $p['stock'],
    'price' => (int) $p['unit_price'],
], $products);

if (!isset($pagination)) {
    $pagination = stokku_paginate($stockOuts, 'stock-pagination', 'transaksi');
    $stockOuts = $pagination['items'];
}

ob_start();
?>

<section>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="page-kicker">Transaksi Keluar</p>
            <h1 class="page-title">Stok Keluar</h1>
            <p class="page-subtitle">Catat transaksi dan lihat riwayat stok keluar produk.</p>
        </div><button id="add-stock" class="btn-primary"><span
                data-icon="plus" data-icon-class="h-4 w-4"></span> Catat Stok Keluar</button>
    </div>
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table min-w-[980px]">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Nilai</th>
                        <th>Alasan keluar</th>
                        <th>Keterangan</th>
                        <th>Dicatat oleh</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody id="stock-rows">
                    <?php foreach ($stockOuts as $row): ?>
                        <tr>
                            <td><b class="font-mono text-ink"><?= htmlspecialchars($row['code']) ?></b></td>
                            <td><?= htmlspecialchars($row['product']) ?></td>
                            <td>
                                <span class="text-danger">
                                    <b>-<?= $row['baseQuantity'] ?></b> <?= htmlspecialchars($row['baseUnit']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (in_array($row['reason'], ['sold', 'Terjual'], true)): ?>
                                    <b class="text-brand"><?= format_rupiah($row['totalRevenue']) ?></b>
                                <?php else: ?>
                                    <b
                                        class="text-danger"><?= $row['totalCost'] !== null ? 'Kerugian ' . format_rupiah($row['totalCost']) : 'Kerugian: -' ?></b>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['reasonLabel']) ?></td>
                            <td><?= htmlspecialchars($row['notes']) ?></td>
                            <td>
                                <b><?= htmlspecialchars($row['createdByName']) ?></b>
                                <small><?= htmlspecialchars($row['createdByRole']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div id="stock-empty" class="<?= empty($stockOuts) ? '' : 'hidden' ?> py-14 text-center text-xs text-ink-muted">
            Data stok keluar tidak tersedia.
        </div>
        <?php require __DIR__ . '/../components/pagination.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../components/modals/stock_out_modal.php'; ?>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>