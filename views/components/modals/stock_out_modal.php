<?php
/**
 * @var array $productOptions
 */
$productOptions = isset($productOptions) && is_array($productOptions) ? $productOptions : [];
$productCatalogJson = json_encode($productOptions, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
?>
<div id="stock-modal" data-modal
    class="modal-backdrop fixed inset-0 z-50 grid hidden place-items-center bg-[#0c1d13]/45 p-4 backdrop-blur-[2px]">
    <div class="modal-panel flex max-h-[92vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-border bg-surface shadow-2xl">
        <div class="flex shrink-0 items-start justify-between border-b border-border-subtle px-6 py-5">
            <div>
                <p class="page-kicker">Transaksi Keluar</p>
                <h2 class="mt-1 text-lg font-bold text-ink">Catat Stok Keluar</h2>
                <p class="mt-1 text-xs text-ink-muted">Stok keluar dicatat dalam satuan dasar produk.</p>
            </div>
            <button data-close-stock data-icon="x" data-icon-class="h-4 w-4" aria-label="Tutup"
                class="rounded-lg p-1.5 text-ink-muted hover:bg-surface-subtle hover:text-ink transition-colors cursor-pointer"></button>
        </div>
        <form id="stock-form" class="flex-1 space-y-4 overflow-y-auto p-6" novalidate data-products="<?= htmlspecialchars($productCatalogJson, ENT_QUOTES) ?>">
            <p id="stock-error" class="hidden rounded-lg bg-danger-soft p-3 text-xs font-semibold text-danger"></p>
            <label class="block text-xs font-bold text-ink" for="stock-product">Pilih produk
                <select id="stock-product" required name="product_id" class="form-input">
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($productOptions as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['name']) ?> (Sisa: <?= $p['stock'] ?> <?= htmlspecialchars($p['baseUnit']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <p data-field-error="product_id" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </label>
            <label class="block text-xs font-bold text-ink" for="stock-qty"><span id="stock-quantity-label">Jumlah keluar</span>
                <input id="stock-qty" required name="quantity" min="1" type="number" class="form-input" placeholder="0" />
                <p data-field-error="quantity" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </label>
            <div id="stock-unit-info" class="stat-tile text-xs">
                <p id="stock-unit-rule" class="font-semibold text-ink-secondary">Pilih produk terlebih dahulu</p>
                <p id="stock-conversion-preview" class="mt-1 font-bold text-brand">Masukkan jumlah yang ingin dikeluarkan</p>
            </div>
            <label id="reason-field" class="block text-xs font-bold text-ink" for="stock-reason">Alasan keluar
                <select id="stock-reason" required name="reason" class="form-input">
                    <option value="sold">Terjual</option>
                    <option value="damaged">Rusak</option>
                    <option value="expired">Kadaluarsa</option>
                </select>
                <p data-field-error="reason" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </label>
            <label class="block text-xs font-bold text-ink" for="stock-notes">Keterangan
                <textarea id="stock-notes" name="description" rows="3" class="form-input !h-auto" style="padding: 12px"
                    placeholder="Tambahkan detail transaksi atau alasan produk keluar"></textarea>
                <p data-field-error="description" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </label>
            <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                <button type="button" data-close-stock class="btn-secondary">Batal</button>
                <button type="submit" id="stock-submit-btn" class="btn-primary disabled:opacity-50">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
