<?php

/** @var array $productDropdown */
$cfg = isset($productDropdown) && is_array($productDropdown) ? $productDropdown : [];

$containerId = (string) ($cfg['containerId'] ?? '');
$buttonId = (string) ($cfg['buttonId'] ?? '');
$labelId = (string) ($cfg['labelId'] ?? '');
$arrowId = (string) ($cfg['arrowId'] ?? '');
$inputId = (string) ($cfg['inputId'] ?? '');
$inputName = (string) ($cfg['inputName'] ?? '');
$menuId = (string) ($cfg['menuId'] ?? '');
$searchId = (string) ($cfg['searchId'] ?? '');
$clearId = (string) ($cfg['clearId'] ?? '');
$listId = (string) ($cfg['listId'] ?? '');
$emptyId = (string) ($cfg['emptyId'] ?? '');

$multiple = !empty($cfg['multiple']);
$checkboxName = (string) ($cfg['checkboxName'] ?? 'product_id[]');
$items = isset($cfg['items']) && is_array($cfg['items']) ? $cfg['items'] : [];
$currentValue = (string) ($cfg['value'] ?? '');
$selectedValues = isset($cfg['values']) && is_array($cfg['values']) ? array_map('strval', $cfg['values']) : [];
$includeAllOption = !$multiple && !empty($cfg['includeAllOption']);
$allLabel = (string) ($cfg['allLabel'] ?? 'Semua Produk');
$defaultLabel = (string) ($cfg['defaultLabel'] ?? ($includeAllOption ? $allLabel : 'Pilih Produk'));
$menuAlign = ($cfg['menuAlign'] ?? 'right') === 'left' ? 'left-0' : 'right-0';
$menuPosition = ($cfg['menuPosition'] ?? 'bottom') === 'top' ? 'bottom-full mb-2' : 'top-full mt-2';
$menuWidthClass = trim((string) ($cfg['menuWidthClass'] ?? 'w-72 sm:w-80'));
$buttonClass = trim((string) ($cfg['buttonClass'] ?? 'px-3.5 py-2'));
$labelClass = trim((string) ($cfg['labelClass'] ?? 'max-w-[180px] sm:max-w-[240px]'));

$currentLabel = $defaultLabel;
if ($multiple) {
    $selectedNames = [];
    foreach ($items as $item) {
        if (in_array((string) ($item['value'] ?? ''), $selectedValues, true)) {
            $selectedNames[] = (string) ($item['name'] ?? '');
        }
    }
    if (count($selectedNames) === 1) {
        $currentLabel = $selectedNames[0];
    } elseif (count($selectedNames) > 1) {
        $currentLabel = count($selectedNames) . ' produk dipilih';
    }
} elseif ($currentValue !== '') {
    foreach ($items as $item) {
        if ((string) ($item['value'] ?? '') === $currentValue) {
            $currentLabel = (string) ($item['name'] ?? $defaultLabel);
            break;
        }
    }
}
?>

<div class="relative"
    <?= $containerId !== '' ? 'id="' . htmlspecialchars($containerId) . '"' : '' ?>
    data-product-dropdown
    <?= $multiple ? 'data-pd-multiple="1"' : '' ?>
    data-pd-default-label="<?= htmlspecialchars($defaultLabel) ?>">
    <button type="button"
        <?= $buttonId !== '' ? 'id="' . htmlspecialchars($buttonId) . '"' : '' ?>
        data-pd-btn
        class="flex items-center gap-2 rounded-xl border border-border bg-surface-subtle px-3.5 text-xs font-medium text-ink transition hover:border-[#c7d0c9] hover:bg-surface focus:border-brand focus:bg-surface focus:ring-2 focus:ring-brand/20 cursor-pointer <?= htmlspecialchars($buttonClass) ?>">
        <span <?= $labelId !== '' ? 'id="' . htmlspecialchars($labelId) . '"' : '' ?>
            data-pd-label
            class="truncate font-semibold <?= htmlspecialchars($labelClass) ?>">
            <?= htmlspecialchars($currentLabel) ?>
        </span>
        <svg <?= $arrowId !== '' ? 'id="' . htmlspecialchars($arrowId) . '"' : '' ?>
            data-pd-arrow
            class="h-3.5 w-3.5 shrink-0 text-ink-muted transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <?php if (!$multiple): ?>
        <input type="hidden"
            <?= $inputId !== '' ? 'id="' . htmlspecialchars($inputId) . '"' : '' ?>
            <?= $inputName !== '' ? 'name="' . htmlspecialchars($inputName) . '"' : '' ?>
            data-pd-input
            value="<?= htmlspecialchars($currentValue) ?>" />
    <?php endif; ?>

    <div <?= $menuId !== '' ? 'id="' . htmlspecialchars($menuId) . '"' : '' ?>
        data-pd-menu
        class="hidden absolute <?= $menuAlign ?> <?= $menuPosition ?> <?= htmlspecialchars($menuWidthClass) ?> rounded-2xl border border-border bg-surface p-2.5 shadow-[0_12px_30px_rgba(0,0,0,0.12)] z-30">
        <div class="relative mb-2">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-muted">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" stroke-width="2"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65" stroke-width="2"></line>
                </svg>
            </span>
            <input type="text"
                <?= $searchId !== '' ? 'id="' . htmlspecialchars($searchId) . '"' : '' ?>
                data-pd-search
                placeholder="Cari nama atau kode produk..."
                autocomplete="off"
                class="h-9 w-full rounded-xl border border-border bg-surface-subtle pl-8 pr-7 text-xs font-medium text-ink outline-none placeholder:text-ink-muted focus:border-brand focus:bg-surface focus:ring-2 focus:ring-brand/20" />
            <button type="button"
                <?= $clearId !== '' ? 'id="' . htmlspecialchars($clearId) . '"' : '' ?>
                data-pd-clear
                class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-ink-muted hover:text-ink">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div <?= $listId !== '' ? 'id="' . htmlspecialchars($listId) . '"' : '' ?>
            data-pd-list
            class="max-h-52 overflow-y-auto space-y-0.5 pr-0.5">
            <?php if ($includeAllOption): ?>
                <?php $isAllActive = $currentValue === ''; ?>
                <button type="button"
                    data-pd-item
                    data-value=""
                    data-name="<?= htmlspecialchars($allLabel) ?>"
                    data-code=""
                    data-always-show="1"
                    class="product-item-btn flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs transition cursor-pointer <?= $isAllActive ? 'bg-brand-soft text-brand font-semibold' : 'text-ink-secondary hover:bg-surface-subtle' ?>">
                    <span class="truncate"><?= htmlspecialchars($allLabel) ?></span>
                </button>
            <?php endif; ?>

            <?php foreach ($items as $item):
                $itemVal = (string) ($item['value'] ?? '');
                $itemName = (string) ($item['name'] ?? '');
                $itemCode = (string) ($item['code'] ?? '');
                $itemUnit = (string) ($item['unit'] ?? '');
                $isActive = $multiple ? in_array($itemVal, $selectedValues, true) : ($itemVal === $currentValue);
            ?>
                <?php if ($multiple): ?>
                    <label data-pd-item
                        data-value="<?= htmlspecialchars($itemVal) ?>"
                        data-name="<?= htmlspecialchars($itemName) ?>"
                        data-code="<?= htmlspecialchars($itemCode) ?>"
                        class="product-item-btn flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-xs transition cursor-pointer <?= $isActive ? 'bg-brand-soft text-brand font-semibold' : 'text-ink-secondary hover:bg-surface-subtle' ?>">
                        <span class="flex min-w-0 items-center gap-2.5">
                            <input type="checkbox"
                                data-pd-checkbox
                                name="<?= htmlspecialchars($checkboxName) ?>"
                                value="<?= htmlspecialchars($itemVal) ?>"
                                data-name="<?= htmlspecialchars($itemName) ?>"
                                <?= $isActive ? 'checked' : '' ?>
                                class="h-4 w-4 shrink-0 rounded text-brand focus:ring-brand" />
                            <span class="truncate"><?= htmlspecialchars($itemName) ?></span>
                        </span>
                        <?php if ($itemCode !== ''): ?>
                            <span class="ml-2 shrink-0 font-mono text-[10px] text-ink-muted"><?= htmlspecialchars($itemCode) ?></span>
                        <?php endif; ?>
                    </label>
                <?php else: ?>
                    <button type="button"
                        data-pd-item
                        data-value="<?= htmlspecialchars($itemVal) ?>"
                        data-name="<?= htmlspecialchars($itemName) ?>"
                        data-code="<?= htmlspecialchars($itemCode) ?>"
                        <?= $itemUnit !== '' ? 'data-unit="' . htmlspecialchars($itemUnit) . '"' : '' ?>
                        class="product-item-btn flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-xs transition cursor-pointer <?= $isActive ? 'bg-brand-soft text-brand font-semibold' : 'text-ink-secondary hover:bg-surface-subtle' ?>">
                        <span class="truncate"><?= htmlspecialchars($itemName) ?></span>
                        <?php if ($itemCode !== ''): ?>
                            <span class="ml-2 shrink-0 font-mono text-[10px] text-ink-muted"><?= htmlspecialchars($itemCode) ?></span>
                        <?php endif; ?>
                    </button>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <div <?= $emptyId !== '' ? 'id="' . htmlspecialchars($emptyId) . '"' : '' ?>
            data-pd-empty
            class="<?= empty($items) && !$includeAllOption ? '' : 'hidden' ?> py-6 text-center text-xs text-ink-muted">
            <p class="font-semibold text-ink-secondary">Produk tidak ditemukan</p>
            <p class="mt-0.5 text-[11px] text-ink-muted">Coba kata kunci atau kode produk lain</p>
        </div>
    </div>
</div>
