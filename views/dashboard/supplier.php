<?php
$title = "Supplier | StokKu";
$pageLabel = "Supplier";
$pageScript = "pages/supplier.js";

$suppliers = isset($suppliers) && is_array($suppliers) ? $suppliers : [];
$products = isset($products) && is_array($products) ? $products : [];

$search = trim((string) ($_GET['q'] ?? ''));

$productCatalog = array_map(static fn(array $p): array => [
    'id' => (int) $p['product_id'],
    'name' => (string) $p['product_name'],
], $products);

if (!isset($pagination)) {
    $pagination = stokku_paginate($suppliers, 'supplier-pagination', 'supplier', 9);
    $suppliers = $pagination['items'];
}

ob_start();
?>

<section>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="page-kicker">Mitra Pemasok</p>
            <h1 class="page-title">Data Supplier</h1>
            <p class="page-subtitle">Kelola kontak supplier dan produk yang dipasok.</p>
        </div><button id="add-supplier" class="btn-primary"><span data-icon="plus" data-icon-class="h-4 w-4"></span>
            Tambah Supplier</button>
    </div>
    <div class="card overflow-hidden">
        <div class="border-b border-border-subtle px-5 py-3.5">
            <form method="get" class="relative max-w-xs"><span data-icon="search"
                    data-icon-class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-muted"></span><input
                    id="supplier-search" name="q" value="<?= htmlspecialchars($search) ?>"
                    placeholder="Cari nama perusahaan atau kontak supplier..." class="search-input" />
            </form>
        </div>
        <div id="supplier-cards" class="grid gap-4 p-5 md:grid-cols-2 xl:grid-cols-3"
            data-catalog="<?= htmlspecialchars(json_encode($productCatalog, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG), ENT_QUOTES) ?>">
            <?php foreach ($suppliers as $supplier):
                $supplierId = (int) ($supplier['supplier_id'] ?? 0);
                $company = (string) ($supplier['name_company'] ?? '');
                $contact = (string) ($supplier['contact_person'] ?? '');
                $phone = (string) ($supplier['phone_number'] ?? '');
                $supplierProducts = is_array($supplier['products'] ?? null) ? $supplier['products'] : [];
                $productNames = array_map(static fn(array $p): string => (string) $p['product_name'], $supplierProducts);
                $supplierJson = json_encode([
                    'id' => $supplierId,
                    'name' => $company,
                    'contact' => $contact,
                    'phone' => $phone,
                    'product_ids' => array_map(static fn(array $p): int => (int) $p['product_id'], $supplierProducts),
                ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
                ?>
                <article
                    class="flex flex-col rounded-xl border border-border bg-surface-subtle/50 p-4 transition hover:border-[#c7d0c9] hover:bg-surface">
                    <div class="mb-4 flex items-start gap-3">
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-[9px] bg-brand-soft text-brand">
                            <span data-icon="truck" data-icon-class="h-5 w-5"></span>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-ink"><?= htmlspecialchars($company) ?></h3>
                            <p class="mt-1 text-[11px] font-medium text-brand">Supplier aktif</p>
                        </div>
                    </div>
                    <dl class="mb-4 flex-1 space-y-3 text-[11px]">
                        <div>
                            <dt class="text-ink-muted">Kontak</dt>
                            <dd class="mt-0.5 font-semibold text-ink"><?= htmlspecialchars($contact) ?> ·
                                <?= htmlspecialchars($phone) ?>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-ink-muted">Produk dipasok</dt>
                            <dd class="mt-0.5 font-semibold text-ink-secondary">
                                <?= htmlspecialchars(implode(', ', $productNames) ?: 'Belum ada produk') ?>
                            </dd>
                        </div>
                    </dl>
                    <div class="mt-auto flex gap-2 border-t border-border-subtle pt-3">
                        <button data-edit="<?= $supplierId ?>"
                            data-supplier="<?= htmlspecialchars($supplierJson, ENT_QUOTES) ?>"
                            class="btn-table-edit">Ubah</button>
                        <button data-delete="<?= $supplierId ?>" data-name="<?= htmlspecialchars($company, ENT_QUOTES) ?>"
                            class="btn-table-delete">Hapus</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div id="supplier-empty"
            class="<?= empty($suppliers) ? '' : 'hidden' ?> py-14 text-center text-xs text-ink-muted">
            <?= $search !== '' ? 'Data supplier tidak ditemukan.' : 'Data supplier tidak tersedia.' ?>
        </div>
        <?php require __DIR__ . '/../components/pagination.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../components/modals/supplier_modal.php'; ?>
<?php require __DIR__ . '/../components/modals/confirm_modal.php'; ?>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>