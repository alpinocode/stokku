<?php
/**
 * @var array $categories
 * @var array $baseUnits
 * @var array $purchaseUnits
 */
$categories = isset($categories) && is_iterable($categories) ? $categories : [];
$baseUnits = isset($baseUnits) && is_iterable($baseUnits) ? $baseUnits : ['Pcs', 'Bks', 'Botol', 'Kotak', 'Pouch', 'Karung', 'Kg', 'Liter'];
$purchaseUnits = isset($purchaseUnits) && is_iterable($purchaseUnits) ? $purchaseUnits : ['Karton', 'Karung', 'Dus', 'Lusin', 'Pack', 'Pcs'];
?>
<div id="product-modal" data-modal
    class="modal-backdrop fixed inset-0 z-50 grid hidden place-items-center bg-[#0c1d13]/45 p-4 backdrop-blur-[2px]">
    <div class="modal-panel flex max-h-[92vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-border bg-surface shadow-2xl">
        <div class="flex shrink-0 items-start justify-between border-b border-border-subtle px-6 py-5">
            <div>
                <p class="page-kicker">Form data</p>
                <h2 id="product-modal-title" class="mt-1 text-lg font-bold text-ink">Tambah Produk</h2>
                <p class="mt-1 text-xs text-ink-muted">Lengkapi informasi di bawah, lalu simpan perubahan.</p>
            </div>
            <button data-close-product data-icon="x" data-icon-class="h-4 w-4"
                class="rounded-lg p-1.5 text-ink-muted hover:bg-surface-subtle hover:text-ink transition-colors cursor-pointer" aria-label="Tutup"></button>
        </div>
        <form id="product-form" class="flex-1 space-y-4 overflow-y-auto p-6" novalidate>
            <p id="product-error" class="hidden rounded-lg bg-danger-soft p-3 text-xs font-semibold text-danger"></p>
            <label class="block text-xs font-bold" for="product-name">Nama produk
                <input id="product-name" required name="product_name" class="form-input" placeholder="Contoh: Gula Pasir 1kg" />
                <p data-field-error="product_name" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
            </label>
            <div id="product-readonly-fields" class="grid hidden grid-cols-2 gap-3">
                <label class="block text-xs font-bold" for="product-sku">Kode produk
                    <input id="product-sku" disabled class="form-input disabled:cursor-not-allowed disabled:bg-[#eef1ef] disabled:text-[#737b76]" />
                </label>
                <label class="block text-xs font-bold" for="product-stock">Jumlah stok
                    <input id="product-stock" disabled type="number" class="form-input disabled:cursor-not-allowed disabled:bg-[#eef1ef] disabled:text-[#737b76]" />
                </label>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <label class="block text-xs font-bold" for="product-price">Harga satuan
                    <input id="product-price" required name="unit_price" min="0" type="number" class="form-input" placeholder="25000" />
                    <p data-field-error="unit_price" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                </label>
                <label class="block text-xs font-bold" for="product-min-stock">Minimal stok
                    <input id="product-min-stock" required name="min_stock" min="0" type="number" class="form-input" placeholder="5" />
                    <p data-field-error="min_stock" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                </label>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <label class="block text-xs font-bold" for="product-base-unit">Satuan dasar
                    <select id="product-base-unit" required name="base_unit" class="form-input">
                        <?php foreach ($baseUnits as $unit): ?>
                            <?php $unit = (string) $unit; ?>
                            <option value="<?= htmlspecialchars($unit, ENT_QUOTES, 'UTF-8') ?>"<?= $unit === 'Pcs' ? ' selected' : '' ?>>
                                <?= htmlspecialchars($unit, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p data-field-error="base_unit" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                </label>

                <label class="block text-xs font-bold" for="product-purchase-unit">Satuan pembelian
                    <select id="product-purchase-unit" required name="purchase_unit" class="form-input">
                        <?php foreach ($purchaseUnits as $unit): ?>
                            <?php $unit = (string) $unit; ?>
                            <option value="<?= htmlspecialchars($unit, ENT_QUOTES, 'UTF-8') ?>"<?= $unit === 'Karton' ? ' selected' : '' ?>>
                                <?= htmlspecialchars($unit, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p data-field-error="purchase_unit" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                </label>
            </div>
            <label class="block text-xs font-bold" for="product-conversion">Isi per satuan pembelian
                <input id="product-conversion" required name="quantity_perunit" min="1" type="number" class="form-input" placeholder="Contoh: 40" />
                <p data-field-error="quantity_perunit" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                <small id="product-conversion-help" class="mt-1 block text-[10px] font-normal text-[#8b928e]">Contoh: 1 dus berisi 40 pcs.</small>
            </label>
            <label class="block text-xs font-bold" for="product-category">Kategori
                <select id="product-category" required name="category_id" class="form-input">
                    <option value="" disabled selected>Pilih Kategori</option>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $cat): ?>
                            <?php
                            $cat = (array) $cat;
                            $catId = (string) ($cat['category_id'] ?? $cat['id'] ?? '');
                            $catName = (string) ($cat['category_name'] ?? $cat['name'] ?? '');
                            ?>
                            <option value="<?= htmlspecialchars($catId, ENT_QUOTES, 'UTF-8') ?>" data-name="<?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($catName, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <p data-field-error="category_id" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                <?php if (empty($categories)): ?>
                    <div class="mt-2 rounded-lg border border-amber-200 bg-amber-50 p-2.5 text-xs font-medium text-amber-800">
                        <p>Data belum tersedia. Tambahkan data terlebih dahulu.</p>
                        <a href="/categories" class="mt-1.5 inline-flex items-center gap-1 rounded-md bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-900 hover:bg-amber-200 transition-colors">Tambah Data Kategori &rarr;</a>
                    </div>
                <?php endif; ?>
            </label>
            <label class="block text-xs font-bold" for="product-description">Keterangan
                <textarea id="product-description" name="description" rows="3" class="form-input !h-auto" required style="padding: 12px"
                    placeholder="Deskripsi singkat produk"></textarea>
                <p data-field-error="description" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
            </label>
            <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                <button type="button" data-close-product class="btn-secondary">Batal</button>
                <button class="btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>