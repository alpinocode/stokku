<?php
$title = "Produk | StokKu";
$pageLabel = "Produk";
$pageScript = "pages/product.js";

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$rawProducts = isset($products) && is_iterable($products) ? $products : [];
$categories  = isset($categories) && is_iterable($categories) ? $categories : [];

$baseUnits = ['Pcs', 'Bks', 'Botol', 'Kotak', 'Pouch', 'Karung', 'Kg', 'Liter'];
$purchaseUnits = ['Karton', 'Karung', 'Dus', 'Lusin', 'Pack', 'Pcs'];

foreach ($rawProducts as $row) {
    $row = (array) $row;
    $baseUnit = trim((string) ($row['base_unit'] ?? $row['baseUnit'] ?? ''));
    $purchaseUnit = trim((string) ($row['purchase_unit'] ?? $row['purchaseUnit'] ?? ''));

    if ($baseUnit !== '' && !in_array($baseUnit, $baseUnits, true)) {
        $baseUnits[] = $baseUnit;
    }
    if ($purchaseUnit !== '' && !in_array($purchaseUnit, $purchaseUnits, true)) {
        $purchaseUnits[] = $purchaseUnit;
    }
}

$normalized = [];
foreach ($rawProducts as $row) {
    $row = (array) $row;

    $stock    = (int) ($row['stock'] ?? 0);
    $minStock = (int) ($row['minStock'] ?? $row['min_stock'] ?? 0);

    $stockInfo = get_stock_status($stock, $minStock);
    $tone      = $stockInfo['tone'];
    $status    = $stockInfo['status'];

    $normalized[] = [
        'id'                      => $row['id'] ?? $row['product_id'] ?? null,
        'name'                    => (string) ($row['product_name'] ?? $row['name'] ?? ''),
        'code'                    => (string) ($row['product_code'] ?? $row['code'] ?? $row['sku'] ?? ''),
        'category'                => (string) ($row['category_name'] ?? $row['category'] ?? '-'),
        'categoryId'              => $row['category_id'] ?? '',
        'description'             => (string) ($row['description'] ?? ''),
        'stock'                   => $stock,
        'baseUnit'                => (string) ($row['base_unit'] ?? $row['baseUnit'] ?? ''),
        'minStock'                => $minStock,
        'purchaseUnit'            => (string) ($row['purchase_unit'] ?? $row['purchaseUnit'] ?? ''),
        'quantityPerPurchaseUnit' => (int) ($row['quantity_perunit'] ?? $row['quantity_per_unit'] ?? $row['quantityPerPurchaseUnit'] ?? 1),
        'price'                   => (float) ($row['unit_price'] ?? $row['price'] ?? 0),
        'tone'                    => $tone,
        'status'                  => $status,
    ];
}

$search = trim((string) ($_GET['q'] ?? ''));

if (!isset($pagination)) {
    $pagination = stokku_paginate($normalized, 'product-pagination', 'produk');
    $products   = $pagination['items'];
} else {
    $products = $normalized;
}

ob_start();
?>

<section>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="page-kicker">Katalog Produk</p>
            <h1 class="page-title">Data Produk</h1>
            <p class="page-subtitle">Kelola seluruh produk dan pantau jumlah stok yang tersedia.</p>
        </div>
        <button id="add-product" type="button" class="btn-primary">
            <span data-icon="plus" data-icon-class="h-4 w-4"></span> Tambah Produk
        </button>
    </div>
    <div class="card overflow-hidden">
        <div class="border-b border-border-subtle px-5 py-3.5">
            <form method="get" class="relative max-w-xs">
                <span data-icon="search"
                    data-icon-class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-muted"></span>
                <input id="product-search" name="q" value="<?= e($search) ?>" placeholder="Cari nama atau kode produk..."
                    class="search-input" />
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table min-w-[820px]">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok tersedia</th>
                        <th>Status</th>
                        <th>Harga satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="product-rows">
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="grid h-[34px] w-[34px] shrink-0 place-items-center rounded-[9px] bg-brand-soft text-brand">
                                        <span data-icon="box" data-icon-class="h-4 w-4"></span>
                                    </div>
                                    <div>
                                        <b><?= e($product['name']) ?></b>
                                        <small class="font-mono"><?= e($product['code']) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-category-id="<?= e($product['categoryId']) ?>"><?= e($product['category']) ?></td>
                            <td>
                                <b><?= number_format($product['stock'], 0, ',', '.') ?></b> <?= e($product['baseUnit']) ?>
                                <small>Minimum <?= number_format($product['minStock'], 0, ',', '.') ?> <?= e($product['baseUnit']) ?> · 1 <?= e($product['purchaseUnit']) ?> = <?= (int) $product['quantityPerPurchaseUnit'] ?> <?= e($product['baseUnit']) ?></small>
                            </td>
                            <td>
                                <span class="status status-<?= e($product['tone']) ?>">
                                    <i></i><?= e($product['status']) ?>
                                </span>
                            </td>
                            <td>Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                            <td>
                                <div class="flex gap-2">
                                    <button type="button" data-edit="<?= e($product['id']) ?>"
                                        data-product="<?= e(json_encode($product, JSON_UNESCAPED_UNICODE)) ?>"
                                        class="btn-table-edit">Ubah</button>
                                    <button type="button" data-delete="<?= e($product['id']) ?>"
                                        data-name="<?= e($product['name']) ?>"
                                        class="btn-table-delete">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div id="product-empty" class="<?= empty($products) ? '' : 'hidden' ?> py-14 text-center text-xs text-ink-muted">
            <?= $search !== '' ? 'Data produk tidak ditemukan.' : 'Data produk tidak tersedia.' ?>
        </div>
        <?php require __DIR__ . '/../components/pagination.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../components/modals/product_modal.php'; ?>
<?php require __DIR__ . '/../components/modals/confirm_modal.php'; ?>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>