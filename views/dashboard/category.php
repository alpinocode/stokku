<?php

/**
 * @var array $categories
 */
$title = "Kategori | StokKu";
$pageLabel = "Kategori";
$pageScript = "pages/category.js";

$categories = isset($categories) && is_array($categories) ? $categories : [];

$search = trim((string) ($_GET['q'] ?? ''));

if (!isset($pagination)) {
    $pagination = stokku_paginate($categories, 'category-pagination', 'kategori');
    $categories = $pagination['items'];
}

ob_start();
?>

<section>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="page-kicker">Master Data</p>
            <h1 class="page-title">Data Kategori</h1>
            <p class="page-subtitle">Kelola seluruh kategori produk yang tersimpan di dalam sistem.</p>
        </div><button id="add-category" class="btn-primary"><span
                data-icon="plus" data-icon-class="h-4 w-4"></span> Tambah Kategori</button>
    </div>
    <div class="card overflow-hidden">
        <div class="border-b border-border-subtle px-5 py-3.5">
            <form method="get" class="relative max-w-xs"><span data-icon="search"
                    data-icon-class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-ink-muted"></span><input
                    id="category-search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama atau kode kategori..."
                    class="search-input" />
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table min-w-[720px]">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Kode Kategori</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="category-rows">
                    <?php foreach ($categories as $category):
                        $categoryId   = (string) ($category['category_id'] ?? '');
                        $categoryCode = (string) ($category['category_code'] ?? '');
                        $categoryName = (string) ($category['category_name'] ?? '');
                        $description  = (string) ($category['description'] ?? '');
                        $categoryJson = json_encode([
                            'id'          => $categoryId,
                            'code'        => $categoryCode,
                            'name'        => $categoryName,
                            'description' => $description,
                        ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
                    ?>
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="grid h-[34px] w-[34px] shrink-0 place-items-center rounded-[9px] bg-brand-soft text-brand"><span data-icon="tag" data-icon-class="h-4 w-4"></span></div>
                                    <div><b><?= htmlspecialchars($categoryName) ?></b></div>
                                </div>
                            </td>
                            <td><span class="inline-block rounded-lg bg-brand-soft px-2.5 py-1 font-mono text-[11px] font-bold text-brand"><?= htmlspecialchars($categoryCode) ?></span></td>
                            <td><?= htmlspecialchars($description !== '' ? $description : '-') ?></td>
                            <td>
                                <div class="flex gap-2">
                                    <button data-edit="<?= htmlspecialchars($categoryId, ENT_QUOTES) ?>" data-category="<?= htmlspecialchars($categoryJson, ENT_QUOTES) ?>" class="btn-table-edit">Ubah</button>
                                    <button data-delete="<?= htmlspecialchars($categoryId, ENT_QUOTES) ?>" data-name="<?= htmlspecialchars($categoryName, ENT_QUOTES) ?>" class="btn-table-delete">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div id="category-empty" class="<?= empty($categories) ? '' : 'hidden' ?> py-14 text-center text-xs text-ink-muted">
            <?= $search !== '' ? 'Data kategori tidak ditemukan.' : 'Belum ada data kategori.' ?>
        </div>
        <?php require __DIR__ . '/../components/pagination.php'; ?>
    </div>
</section>

<?php require __DIR__ . '/../components/modals/category_modal.php'; ?>
<?php require __DIR__ . '/../components/modals/confirm_modal.php'; ?>

<?php
$content = ob_get_clean();

include __DIR__ . "/../layout/app.php";
?>