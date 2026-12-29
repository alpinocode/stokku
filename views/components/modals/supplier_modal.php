<?php
/**
 * @var array $products
 */
$products = isset($products) && is_iterable($products) ? $products : [];
?>
<div id="supplier-modal" data-modal
    class="modal-backdrop fixed inset-0 z-50 grid hidden place-items-center bg-[#0c1d13]/45 p-4 backdrop-blur-[2px]">
    <div class="modal-panel flex max-h-[92vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-border bg-surface shadow-2xl">
        <div class="flex shrink-0 items-start justify-between border-b border-border-subtle px-6 py-5">
            <div>
                <p class="page-kicker">Form data</p>
                <h2 id="supplier-modal-title" class="mt-1 text-lg font-bold text-ink">Tambah Supplier</h2>
                <p class="mt-1 text-xs text-ink-muted">Lengkapi informasi di bawah, lalu simpan perubahan.</p>
            </div>
            <button data-close-supplier data-icon="x" data-icon-class="h-4 w-4" aria-label="Tutup"
                class="rounded-lg p-1.5 text-ink-muted hover:bg-surface-subtle hover:text-ink transition-colors cursor-pointer"></button>
        </div>
        <form id="supplier-form" class="flex-1 space-y-4 overflow-y-auto p-6" novalidate>
            <p id="supplier-error" class="hidden rounded-lg bg-danger-soft p-3 text-xs font-semibold text-danger"></p>
            <label class="block text-xs font-bold text-ink" for="supplier-name">Nama perusahaan
                <input id="supplier-name" required name="name_company" class="form-input"
                    placeholder="Contoh: PT Pangan Nusantara" />
                <p data-field-error="name_company" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </label>
            <label class="block text-xs font-bold text-ink" for="supplier-contact">Nama kontak
                <input id="supplier-contact" required name="contact_person" class="form-input"
                    placeholder="Nama PIC supplier" />
                <p data-field-error="contact_person" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </label>
            <label class="block text-xs font-bold text-ink" for="supplier-phone">Nomor telepon
                <input id="supplier-phone" required name="phone_number" class="form-input"
                    placeholder="08xx xxxx xxxx" />
                <p data-field-error="phone_number" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </label>
            <fieldset>
                <legend class="mb-1.5 text-xs font-bold text-ink">Produk yang dipasok <span class="text-danger">*</span></legend>
                <?php
                $supplierProductItems = [];
                foreach ($products as $p) {
                    $supplierProductItems[] = [
                        'value' => (string) ($p['product_id'] ?? $p['id'] ?? ''),
                        'name'  => (string) ($p['product_name'] ?? $p['name'] ?? ''),
                        'code'  => (string) ($p['product_code'] ?? ''),
                    ];
                }
                $productDropdown = [
                    'multiple'       => true,
                    'checkboxName'   => 'product_id[]',
                    'listId'         => 'supplier-products',
                    'defaultLabel'   => 'Pilih produk yang dipasok',
                    'menuAlign'      => 'left',
                    'menuPosition'   => 'top',
                    'menuWidthClass' => 'w-full',
                    'buttonClass'    => 'h-[42px] w-full justify-between',
                    'labelClass'     => 'max-w-[calc(100%-24px)]',
                    'items'          => $supplierProductItems,
                ];
                require __DIR__ . '/../product_dropdown.php';
                ?>
                <p data-field-error="product_id" class="mt-1 hidden text-[11px] font-semibold text-danger"></p>
            </fieldset>
            <div class="flex justify-end gap-2 border-t border-border-subtle pt-4">
                <button type="button" data-close-supplier class="btn-secondary">Batal</button>
                <button class="btn-primary">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>