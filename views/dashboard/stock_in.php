<?php
$title = "Stok Masuk | StokKu";
$pageLabel = "Stok Masuk";
$pageScript = "pages/stock_in.js";

$stockIns = isset($stockIns) && is_array($stockIns) ? $stockIns : [];
$products = isset($products) && is_array($products) ? $products : [];

$rows = [];
foreach ($stockIns as $row) {
    $quantity = (int) ($row['quantity'] ?? 0);
    $price    = (int) ($row['price_stock_in'] ?? $row['price_stock_out'] ?? 0);
    $rows[] = [
        'code'                 => (string) ($row['transaction_code'] ?? ''),
        'product'              => (string) ($row['product_name'] ?? '-'),
        'inputQuantity'        => $quantity,
        'inputUnit'            => (string) ($row['purchase_unit'] ?? ''),
        'baseQuantity'         => $quantity * (int) ($row['quantity_perunit'] ?? 0),
        'baseUnit'             => (string) ($row['base_unit'] ?? ''),
        'totalPurchaseCost'    => $price * $quantity,
        'purchasePricePerUnit' => $price,
        'partner'              => (string) ($row['supplier_company'] ?? '-'),
        'notes'                => (string) (($row['description'] ?? '') !== '' ? $row['description'] : '-'),
        'createdByName'        => (string) ($row['user_name'] ?? '-'),
        'createdByRole'        => format_role((string) ($row['user_role'] ?? '')),
        'date'                 => format_date_indonesia($row),
    ];
}
$stockIns = $rows;

$productOptions = array_map(static fn(array $p): array => [
    'id'           => (int) $p['product_id'],
    'name'         => (string) $p['product_name'],
    'purchaseUnit' => (string) $p['purchase_unit'],
    'baseUnit'     => (string) $p['base_unit'],
    'conversion'   => (int) $p['quantity_perunit'],
    'suppliers'    => array_map(static fn(array $s): array => ['id' => (int) $s['supplier_id'], 'name' => (string) $s['name']], $p['suppliers'] ?? []),
], $products);

$supplierOptions = array_map(static fn(array $s): array => [
    'id'   => (int) $s['supplier_id'],
    'name' => (string) $s['name_company'],
], $suppliers ?? []);

if (!isset($pagination)) {
    $pagination = stokku_paginate($stockIns, 'stock-pagination', 'transaksi');
    $stockIns = $pagination['items'];
}

ob_start();
?>

<section>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="page-kicker">Transaksi Masuk</p>
            <h1 class="page-title">Stok Masuk</h1>
            <p class="page-subtitle">Catat transaksi dan lihat riwayat stok masuk produk.</p>
        </div><button id="add-stock" class="btn-primary"><span
                data-icon="plus" data-icon-class="h-4 w-4"></span> Catat Stok Masuk</button>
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
                        <th>Supplier</th>
                        <th>Keterangan</th>
                        <th>Dicatat oleh</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody id="stock-rows">
                    <?php foreach ($stockIns as $row): ?>
                        <tr>
                            <td><b class="font-mono text-ink"><?= htmlspecialchars($row['code']) ?></b></td>
                            <td><?= htmlspecialchars($row['product']) ?></td>
                            <td>
                                <span class="text-brand">
                                    <b>+<?= $row['inputQuantity'] ?></b> <?= htmlspecialchars($row['inputUnit']) ?>
                                    <small><?= $row['baseQuantity'] ?> <?= htmlspecialchars($row['baseUnit']) ?></small>
                                </span>
                            </td>
                            <td>
                                <b><?= format_rupiah($row['totalPurchaseCost']) ?></b>
                                <small><?= format_rupiah($row['purchasePricePerUnit']) ?> / <?= htmlspecialchars($row['inputUnit']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['partner']) ?></td>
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
        <div id="stock-empty" class="<?= empty($stockIns) ? '' : 'hidden' ?> py-14 text-center text-xs text-ink-muted">
            Data stok masuk tidak tersedia.
        </div>
        <?php require __DIR__ . '/../components/pagination.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../components/modals/stock_in_modal.php'; ?>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>