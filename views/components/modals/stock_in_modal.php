<?php
/**
 * @var array $productOptions
 */
$productOptions = isset($productOptions) && is_array($productOptions) ? $productOptions : [];
$supplierOptions = isset($supplierOptions) && is_array($supplierOptions) ? $supplierOptions : [];
$productCatalogJson = json_encode($productOptions, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
$supplierCatalogJson = json_encode($supplierOptions, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
?>
<div id="stock-modal" data-modal
    class="modal-backdrop fixed inset-0 z-50 grid hidden place-items-center bg-[#0c1d13]/45 p-4 backdrop-blur-[2px]">
    <div class="modal-panel flex max-h-[92vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-border bg-surface shadow-2xl">
        <div class="flex shrink-0 items-start justify-between border-b border-border-subtle px-6 py-5">
            <div>
                <p class="page-kicker">Transaksi Masuk</p>
                <h2 class="mt-1 text-lg font-bold text-ink">Catat Stok Masuk</h2>
                <p class="mt-1 text-xs text-ink-muted">Jumlah kemasan akan dikonversi ke satuan dasar.</p>
            </div>
            <button data-close-stock data-icon="x" data-icon-class="h-4 w-4" aria-label="Tutup"
                class="rounded-lg p-1.5 text-ink-muted hover:bg-surface-subtle hover:text-ink transition-colors cursor-pointer"></button>
        </div>
        <form id="stock-form" class="flex-1 space-y-4 overflow-y-auto p-6" novalidate data-products="<?= htmlspecialchars($productCatalogJson, ENT_QUOTES) ?>" data-suppliers="<?= htmlspecialchars($supplierCatalogJson, ENT_QUOTES) ?>">
            <p id="stock-error" class="hidden rounded-lg bg-danger-soft p-3 text-xs font-semibold text-danger"></p>
            <label class="block text-xs font-bold text-ink" for="stock-product">Pilih produk
                <select id="stock-product" required name="product_id" class="form-input">
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($productOptions as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['name']) ?> (Kemasan: <?= htmlspecialchars($p['purchaseUnit']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <p data-field-error="product_id" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                <?php if (empty($productOptions)): ?>
                    <div class="mt-2 rounded-lg border border-amber-200 bg-amber-50 p-2.5 text-xs font-medium text-amber-800">
                        <p>Data belum tersedia. Tambahkan data terlebih dahulu.</p>
                        <a href="/products" class="mt-1.5 inline-flex items-center gap-1 rounded-md bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-900 hover:bg-amber-200 transition-colors">Tambah Data Produk &rarr;</a>
                    </div>
                <?php endif; ?>
                <div id="product-warning" class="hidden mt-2 rounded-lg border border-amber-200 bg-amber-50 p-2.5 text-xs font-medium text-amber-800">
                    <p>Data belum tersedia. Hubungkan produk pada supplier terlebih dahulu.</p>
                    <a href="/suppliers" class="mt-1.5 inline-flex items-center gap-1 rounded-md bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-900 hover:bg-amber-200 transition-colors">Atur di Data Supplier &rarr;</a>
                </div>
            </label>
            <label class="block text-xs font-bold" for="stock-qty"><span id="stock-quantity-label">Jumlah kemasan masuk</span>
                <input id="stock-qty" required name="quantity" min="1" type="number" class="form-input" placeholder="0" />
                <p data-field-error="quantity" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
            </label>
            <label class="block text-xs font-bold" for="stock-purchase-price"><span id="stock-purchase-price-label">Harga beli per kemasan</span>
                <input id="stock-purchase-price" required name="price_stock_in" min="1" step="1" type="number" class="form-input" placeholder="Contoh: 80000" />
                <p data-field-error="price_stock_in" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
            </label>
            <div id="stock-unit-info" class="stat-tile text-xs">
                <p id="stock-unit-rule" class="font-semibold text-ink-secondary">Pilih produk terlebih dahulu</p>
                <p id="stock-conversion-preview" class="mt-1 font-bold text-brand">Masukkan jumlah kemasan masuk</p>
            </div>
            <label id="supplier-field" class="block text-xs font-bold" for="stock-partner">Supplier
                <select id="stock-partner" required name="supplier_id" class="form-input">
                    <option value="">-- Pilih Supplier --</option>
                    <?php foreach ($supplierOptions as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <p data-field-error="supplier_id" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
                <?php if (empty($supplierOptions)): ?>
                    <div class="mt-2 rounded-lg border border-amber-200 bg-amber-50 p-2.5 text-xs font-medium text-amber-800">
                        <p>Data belum tersedia. Tambahkan data terlebih dahulu.</p>
                        <a href="/suppliers" class="mt-1.5 inline-flex items-center gap-1 rounded-md bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-900 hover:bg-amber-200 transition-colors">Tambah Data Supplier &rarr;</a>
                    </div>
                <?php endif; ?>
            </label>
            <div id="supplier-warning" class="hidden rounded-lg border border-amber-200 bg-amber-50 p-2.5 text-xs font-medium text-amber-800">
                <p>Data belum tersedia. Hubungkan supplier pada produk ini terlebih dahulu.</p>
                <a href="/suppliers" class="mt-1.5 inline-flex items-center gap-1 rounded-md bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-900 hover:bg-amber-200 transition-colors">Atur di Data Supplier &rarr;</a>
            </div>
            <label class="block text-xs font-bold" for="stock-notes">Keterangan
                <textarea id="stock-notes" name="description" rows="3" class="form-input !h-auto" style="padding: 12px"
                    placeholder="Contoh: Pesanan rutin mingguan, kondisi produk baik"></textarea>
                <p data-field-error="description" class="mt-1 hidden text-[11px] font-semibold text-red-600"></p>
            </label>
            <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                <button type="button" data-close-stock class="btn-secondary">Batal</button>
                <button type="submit" id="stock-submit-btn" class="btn-primary disabled:opacity-50">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
